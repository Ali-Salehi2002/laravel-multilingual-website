<?php

namespace App\Support;

use App\Models\Projects;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PublicContentTranslations
{
    public const ENDPOINT = 'https://translation.googleapis.com/language/translate/v2';

    public function requestTranslations(string $apiKey, array $texts): Response
    {
        return Http::connectTimeout(2)->timeout(4)
            ->acceptJson()
            ->withHeader('X-Goog-Api-Key', $apiKey)
            ->post(self::ENDPOINT, [
                'source' => 'fa',
                'target' => 'en',
                'format' => 'text',
                'model' => 'nmt',
                'q' => $texts,
            ]);
    }

    public function cards(iterable $projects, bool $withSummary = false): array
    {
        return $this->records($projects, $withSummary ? ['title', 'summary'] : ['title']);
    }

    public function details(Projects $project): array
    {
        return $this->records([$project], ['title', 'client', 'metadesc'], ['description'])[$project->id] ?? [];
    }

    public function records(iterable $records, array $fields, array $htmlFields = []): array
    {
        $apiKey = config('services.google_translate.key');
        if (!app()->isLocale('en') || blank($apiKey)) {
            return [];
        }

        $texts = [];
        $documents = [];
        $plainFields = [];
        foreach ($records as $record) {
            if ($record->preview || $record->recyclebin || ($record instanceof Projects && !$record->active)) {
                continue;
            }

            foreach ($htmlFields as $field) {
                $document = $this->parseDescription((string) $record->$field);
                if ($document) {
                    [$root, $nodes] = $document;
                    $documents[] = [$record->id, $field, $root, $nodes];
                    foreach ($nodes as [$node, $original]) {
                        $texts[$this->cacheKey($original)] = $original;
                    }
                }
            }

            foreach ($fields as $field) {
                $original = $field === 'summary'
                    ? Str::limit(trim(html_entity_decode(strip_tags($record->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 400)
                    : trim((string) $record->$field);

                if ($this->needsTranslation($original)) {
                    $key = $this->cacheKey($original);
                    $texts[$key] = $original;
                    $plainFields[$record->id][$field] = $key;
                }
            }
        }

        $translations = $this->translateTexts($texts, $apiKey);
        $result = [];
        foreach ($plainFields as $id => $fieldKeys) {
            foreach ($fieldKeys as $field => $key) {
                if (isset($translations[$key])) {
                    $result[$id][$field] = $translations[$key];
                }
            }
        }

        foreach ($documents as [$id, $field, $root, $nodes]) {
            if ($nodes === []) {
                continue;
            }
            foreach ($nodes as [$node, $original]) {
                if (!isset($translations[$this->cacheKey($original)])) {
                    continue 2;
                }
            }
            foreach ($nodes as [$node, $original]) {
                $node->data = str_replace($original, $translations[$this->cacheKey($original)], $node->data);
            }
            $result[$id][$field] = '';
            foreach ($root->childNodes as $child) {
                $result[$id][$field] .= $root->ownerDocument->saveHTML($child);
            }
        }

        return $result;
    }

    private function parseDescription(string $html): ?array
    {
        if (!$this->needsTranslation($html)) {
            return null;
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>'.$html.'</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
        );
        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body) {
            return null;
        }

        $xpath = new DOMXPath($document);
        $nodes = [];
        foreach ($xpath->query('.//text()[not(ancestor::script or ancestor::style or ancestor::code or ancestor::pre)]', $body) as $node) {
            $original = preg_replace('/^[\s\x{00a0}]+|[\s\x{00a0}]+$/u', '', $node->data);
            if ($this->needsTranslation($original)) {
                $nodes[] = [$node, $original];
            }
        }

        foreach ($xpath->query('.//*[@dir="rtl" or contains(@style, "text-align") or contains(@style, "direction")]', $body) as $element) {
            if ($element->getAttribute('dir') === 'rtl') {
                $element->setAttribute('dir', 'auto');
            }
            $style = $element->getAttribute('style');
            if ($style !== '') {
                $element->setAttribute('style', preg_replace(
                    ['/(\btext-align\s*:\s*)right\b/i', '/(\bdirection\s*:\s*)rtl\b/i'],
                    ['$1start', '$1ltr'],
                    $style,
                ));
            }
        }

        return [$body, $nodes];
    }

    private function needsTranslation(string $value): bool
    {
        return preg_match('/\p{Arabic}/u', $value) === 1;
    }

    private function cacheKey(string $text): string
    {
        return 'project-translation:google:fa:en:'.hash('sha256', $text);
    }

    private function translateTexts(array $texts, string $apiKey): array
    {
        if ($texts === []) {
            return [];
        }

        $translated = array_filter(Cache::many(array_keys($texts)), 'is_string');
        $cooldownKey = 'project-translation:google:cooldown:'.hash('sha256', $apiKey);
        if (Cache::has($cooldownKey)) {
            return $translated;
        }

        $batches = [];
        $batch = [];
        $bytes = 0;
        foreach (array_diff_key($texts, $translated) as $key => $text) {
            $size = strlen(json_encode($text)) + 1;
            if ($size > 50_000) {
                continue;
            }
            if (count($batch) >= 100 || $bytes + $size > 50_000) {
                $batches[] = $batch;
                $batch = [];
                $bytes = 0;
            }
            $batch[$key] = $text;
            $bytes += $size;
        }
        if ($batch !== []) {
            $batches[] = $batch;
        }

        foreach ($batches as $batch) {
            try {
                $response = $this->requestTranslations($apiKey, array_values($batch));
                $entries = $response->successful() ? $response->json('data.translations') : null;
                if (!is_array($entries) || count($entries) !== count($batch)) {
                    Log::warning('Public translation service returned an unexpected response.', ['status' => $response->status()]);
                    Cache::put($cooldownKey, true, 60);
                    break;
                }
            } catch (ConnectionException) {
                Log::warning('Public translation service could not be reached.');
                Cache::put($cooldownKey, true, 60);
                break;
            }

            $newTranslations = [];
            foreach (array_keys($batch) as $index => $key) {
                $text = $entries[$index]['translatedText'] ?? null;
                if (is_string($text) && trim($text) !== '') {
                    $newTranslations[$key] = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            }
            Cache::putMany($newTranslations, now()->addDays(30));
            $translated += $newTranslations;
        }

        return $translated;
    }
}
