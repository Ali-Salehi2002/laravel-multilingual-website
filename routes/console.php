<?php

use App\Models\Blog;
use App\Models\Projects;
use App\Support\PublicContentTranslations;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('translation:check {--project= : Check a published project and cache its translation}', function () {
    $translator = app(PublicContentTranslations::class);
    $provider = $translator->configuredProvider();
    if ($provider === null) {
        $this->error('Set LIBRETRANSLATE_URL in .env and refresh the Laravel configuration cache.');
        return 1;
    }

    if ($this->option('project') !== null) {
        $project = Projects::query()
            ->where('active', 1)
            ->where('preview', 0)
            ->where('recyclebin', 0)
            ->find($this->option('project'));
        if ($project === null) {
            $this->error('Published project not found.');
            return 1;
        }

        app()->setLocale('en');
        $translation = $translator->details($project);
        $titleTranslated = isset($translation['title']) && $translation['title'] !== $project->title;
        $descriptionTranslated = isset($translation['description'])
            && trim(strip_tags($translation['description'])) !== trim(strip_tags($project->description));

        $this->line('Project title: '.($translation['title'] ?? $project->title));
        if (!$titleTranslated || !$descriptionTranslated) {
            $this->error('The project title or description did not translate. Check the Laravel translation warnings.');
            return 1;
        }

        $this->info('English project title and description are available.');
        return 0;
    }

    $name = $provider === 'libretranslate' ? 'LibreTranslate' : 'Google Cloud Translation';
    $sample = 'سلام';
    try {
        $response = $translator->requestTranslations($provider, [$sample]);
    } catch (ConnectionException) {
        $this->error('The server could not reach '.$name.'.');
        return 1;
    }

    $text = $translator->translatedTexts($provider, $response)[0] ?? null;
    if (!is_string($text) || trim($text) === '' || trim($text) === $sample) {
        $this->error($name.' did not return a translation (HTTP '.$response->status().').');
        return 1;
    }

    $this->info($name.' returned a Persian-to-English translation: '.$text);
    return 0;
})->purpose('Check the configured Persian-to-English translation service');

Artisan::command('translation:warm-projects', function () {
    $translator = app(PublicContentTranslations::class);
    if ($translator->configuredProvider() === null) {
        $this->error('Set LIBRETRANSLATE_URL in .env and refresh the Laravel configuration cache.');
        return 1;
    }

    app()->setLocale('en');
    config(['services.libretranslate.timeout' => max(90, (float) config('services.libretranslate.timeout'))]);

    $hasMissingTranslation = static function ($record, array $translations, array $fields): bool {
        foreach ($fields as $field) {
            $source = $field === 'summary' ? $record->description : $record->$field;
            $plain = html_entity_decode(strip_tags((string) $source), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('/(?=\p{Arabic})\p{L}/u', $plain) && !isset($translations[$field])) {
                return true;
            }
        }

        return false;
    };

    $blogFields = ['title', 'minidescription', 'metadesc'];
    $missingBlogs = [];
    Blog::query()
        ->where('preview', 0)
        ->where('recyclebin', 0)
        ->select('id', 'title', 'minidescription', 'metadesc', 'description', 'preview', 'recyclebin')
        ->chunkByIdDesc(4, function ($blogs) use ($translator, $blogFields, $hasMissingTranslation, &$missingBlogs) {
            $translations = $translator->records($blogs, $blogFields, ['description']);
            foreach ($blogs as $blog) {
                if ($hasMissingTranslation($blog, $translations[$blog->id] ?? [], [...$blogFields, 'description'])) {
                    $missingBlogs[] = $blog->id;
                }
            }
        });

    $projectFields = ['title', 'summary', 'client', 'metadesc'];
    $missingProjects = [];

    Projects::query()
        ->where('active', 1)
        ->where('preview', 0)
        ->where('recyclebin', 0)
        ->select('id', 'title', 'description', 'client', 'metadesc', 'active', 'preview', 'recyclebin')
        ->chunkByIdDesc(4, function ($projects) use ($translator, $projectFields, $hasMissingTranslation, &$missingProjects) {
            $translations = $translator->records($projects, $projectFields, ['description']);
            foreach ($projects as $project) {
                if ($hasMissingTranslation($project, $translations[$project->id] ?? [], [...$projectFields, 'description'])) {
                    $missingProjects[] = $project->id;
                }
            }
        });

    if ($missingBlogs !== []) {
        $this->warn('Incomplete translations for articles '.implode(', ', $missingBlogs));
    }
    if ($missingProjects !== []) {
        $this->warn('Incomplete translations for projects '.implode(', ', $missingProjects));
    }
    if ($missingBlogs !== [] || $missingProjects !== []) {
        return 1;
    }

    $this->info('English project and article translations are ready.');
    return 0;
})->purpose('Cache English translations for published projects and articles');
