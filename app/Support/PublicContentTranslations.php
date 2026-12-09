<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\Projects;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PublicContentTranslations
{
    public const ENDPOINT = 'https://translation.googleapis.com/language/translate/v2';

    public function configuredProvider(): ?string
    {
        return match (true) {
            filled(config('services.libretranslate.url')) => 'libretranslate',
            filled(config('services.google_translate.key')) => 'google',
            default => null,
        };
    }

    public function requestTranslations(string $provider, array $texts): Response
    {
        $payload = ['source' => 'fa', 'target' => 'en', 'format' => 'text', 'q' => $texts];
        $request = Http::connectTimeout(2)->acceptJson()->withoutRedirecting();

        if ($provider === 'libretranslate') {
            $url = rtrim(config('services.libretranslate.url'), '/');

            return $request->timeout((float) config('services.libretranslate.timeout', 25))
                ->post($url.'/translate', $payload);
        }

        return $request->timeout(4)
            ->withHeader('X-Goog-Api-Key', config('services.google_translate.key'))
            ->post(self::ENDPOINT, $payload + ['model' => 'nmt']);
    }

    public function translatedTexts(string $provider, Response $response): ?array
    {
        if (!$response->successful()) {
            return null;
        }

        if ($provider === 'libretranslate') {
            $texts = $response->json('translatedText');

            return is_array($texts) && array_is_list($texts) ? $texts : null;
        }

        $entries = $response->json('data.translations');

        return is_array($entries) ? array_column($entries, 'translatedText') : null;
    }

    public function cards(iterable $projects, bool $withSummary = false, bool $fetchMissing = true): array
    {
        return $this->records($projects, $withSummary ? ['title', 'summary'] : ['title'], fetchMissing: $fetchMissing);
    }

    public function details(Projects $project, bool $fetchMissing = true): array
    {
        return $this->records([$project], ['title', 'client', 'metadesc'], ['description'], $fetchMissing)[$project->id] ?? [];
    }

    public function records(iterable $records, array $fields, array $htmlFields = [], bool $fetchMissing = true): array
    {
        if (!app()->isLocale('en')) {
            return [];
        }

        $provider = $this->configuredProvider();
        $texts = [];
        $descriptionTexts = [];
        $documents = [];
        $plainFields = [];
        foreach ($records as $record) {
            if ($record->preview || $record->recyclebin || ($record instanceof Projects && !$record->active)) {
                continue;
            }

            $reviewed = match (true) {
                $record instanceof Blog => Lang::get('blog_content'),
                $record instanceof Projects => Lang::get('project_content'),
                default => [],
            };
            foreach ($htmlFields as $field) {
                $document = $this->parseDescription((string) $record->$field);
                if ($document) {
                    [$root, $nodes] = $document;
                    $documents[] = [$record->id, $field, $root, $nodes];
                    foreach ($nodes as [$node, $original]) {
                        $descriptionTexts[$original] = $reviewed[Str::squish($original)] ?? null;
                    }
                }
            }

            foreach ($fields as $field) {
                $original = $field === 'summary'
                    ? Str::limit(trim(html_entity_decode(strip_tags($record->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 400)
                    : trim((string) $record->$field);

                if ($this->needsTranslation($original)) {
                    $texts[$original] = $reviewed[Str::squish($original)] ?? null;
                    $plainFields[$record->id][$field] = $original;
                }
            }
        }

        if ($provider === 'libretranslate') {
            $translations = $this->translateTexts($texts, $provider, $fetchMissing);
            $translations += $this->translateTexts(
                array_diff_key($descriptionTexts, $translations),
                $provider,
                $fetchMissing,
                descriptions: true,
            );
        } else {
            $translations = $this->translateTexts($descriptionTexts + $texts, $provider, $fetchMissing);
        }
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
                if (!isset($translations[$original])) {
                    continue 2;
                }
            }
            foreach ($nodes as [$node, $original]) {
                $node->data = str_replace($original, $translations[$original], $node->data);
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

    private function cacheKey(string $provider, string $text): string
    {
        return 'project-translation:'.$provider.':fa:en:'.hash('sha256', $text);
    }

    private function translateTexts(array $texts, ?string $provider, bool $fetchMissing, bool $descriptions = false): array
    {
        $translations = array_filter($texts, 'is_string');
        if ($provider === null) {
            return $translations;
        }

        $originals = [];
        foreach (array_diff_key($texts, $translations) as $original => $_) {
            $originals[$this->cacheKey($provider, $original)] = $original;
        }
        if ($originals === []) {
            return $translations;
        }

        $cached = array_filter(Cache::many(array_keys($originals)), $this->isUsableTranslation(...));
        $pending = array_diff_key($originals, $cached);
        if ($fetchMissing && $pending !== []) {
            $cached += $this->fetchTranslations($pending, $provider, $descriptions);
        }

        foreach ($cached as $key => $translation) {
            $translations[$originals[$key]] = $translation;
        }

        return $translations;
    }

    private function isUsableTranslation(mixed $text): bool
    {
        return is_string($text) && trim($text) !== '' && preg_match('/(?=\p{Arabic})\p{L}/u', $text) === 0;
    }

    private function fetchTranslations(array $texts, string $provider, bool $descriptions): array
    {
        $endpointSetting = $provider === 'libretranslate'
            ? config('services.libretranslate.url')
            : config('services.google_translate.key');
        $cooldownKey = 'project-translation:'.$provider.':cooldown:'.hash('sha256', $endpointSetting);
        if ($provider === 'libretranslate') {
            $cooldownKey .= $descriptions ? ':descriptions' : ':plain';
            $cooldownKey .= ':'.(float) config('services.libretranslate.timeout', 25);
        }
        if (Cache::has($cooldownKey)) {
            return [];
        }

        $batchLimit = $provider === 'libretranslate' ? ($descriptions ? 3 : 8) : 100;
        $batchBytes = $provider === 'libretranslate' ? 10_000 : 50_000;
        $batches = [];
        $batch = [];
        $bytes = 0;
        foreach ($texts as $key => $text) {
            $size = strlen(json_encode($text)) + 1;
            if ($size > 50_000) {
                continue;
            }
            if ($batch !== [] && (count($batch) >= $batchLimit || $bytes + $size > $batchBytes)) {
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

        $translated = [];
        foreach ($batches as $batch) {
            try {
                $response = $this->requestTranslations($provider, array_values($batch));
                $entries = $this->translatedTexts($provider, $response);
                if ($entries === null || count($entries) !== count($batch)) {
                    Log::warning('Public translation service returned an unexpected response.', [
                        'provider' => $provider,
                        'status' => $response->status(),
                    ]);
                    Cache::put($cooldownKey, true, 60);
                    break;
                }
            } catch (ConnectionException) {
                Log::warning('Public translation service could not be reached.', ['provider' => $provider]);
                Cache::put($cooldownKey, true, 60);
                break;
            }

            $newTranslations = [];
            foreach (array_keys($batch) as $index => $key) {
                $text = $entries[$index] ?? null;
                if ($provider === 'google' && is_string($text)) {
                    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
                if ($this->isUsableTranslation($text)) {
                    $newTranslations[$key] = $text;
                }
            }
            Cache::putMany($newTranslations, now()->addDays(30));
            $translated += $newTranslations;
        }

        return $translated;
    }
}
