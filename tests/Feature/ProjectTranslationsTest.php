<?php

namespace Tests\Feature;

use App\Models\Projects;
use App\Support\PublicContentTranslations;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProjectTranslationsTest extends TestCase
{
    public function test_libretranslate_is_used_for_project_content_when_configured(): void
    {
        $url = 'http://127.0.0.1:5000';
        config([
            'services.libretranslate.url' => $url.'/',
            'services.google_translate.key' => 'unused-test-key',
            'cache.default' => 'array',
        ]);
        app()->setLocale('en');
        Http::preventStrayRequests();
        $translatedTexts = ['فونداسیون بتنی' => 'Concrete foundation', 'اجرای فونداسیون' => 'Foundation construction'];
        Http::fake([$url.'/translate' => fn (Request $request) => Http::response([
            'translatedText' => array_map(fn ($text) => $translatedTexts[$text], $request['q']),
        ])]);

        $project = new Projects([
            'title' => 'اجرای فونداسیون',
            'description' => '<p dir="rtl">فونداسیون بتنی</p>',
            'active' => true,
        ]);
        $project->id = 1;

        $translator = app(PublicContentTranslations::class);
        $translated = $translator->details($project);

        $this->assertSame('Foundation construction', $translated['title']);
        $this->assertSame('<p dir="auto">Concrete foundation</p>', $translated['description']);
        $this->assertSame($translated, $translator->details($project));
        Http::assertSent(fn (Request $request) => $request->url() === $url.'/translate'
            && !$request->hasHeader('X-Goog-Api-Key')
            && $request->data() === [
                'source' => 'fa',
                'target' => 'en',
                'format' => 'text',
                'q' => ['اجرای فونداسیون'],
            ]);
        Http::assertSent(fn (Request $request) => $request['q'] === ['فونداسیون بتنی']);
        Http::assertSentCount(2);
    }

    public function test_a_slow_description_does_not_block_project_titles(): void
    {
        $url = 'http://127.0.0.1:5000';
        config(['services.libretranslate.url' => $url, 'cache.default' => 'array']);
        app()->setLocale('en');
        Http::preventStrayRequests();
        Http::fake([$url.'/translate' => function (Request $request) {
            if ($request['q'] === ['شرح پروژه']) {
                return Http::response([], 504);
            }

            return Http::response(['translatedText' => ['Translated title']]);
        }]);

        $project = new Projects(['title' => 'اجرای فونداسیون', 'description' => '<p>شرح پروژه</p>', 'active' => true]);
        $project->id = 1;
        $anotherProject = new Projects(['title' => 'مرمت پل', 'active' => true]);
        $anotherProject->id = 2;
        $translator = app(PublicContentTranslations::class);

        $this->assertSame(['title' => 'Translated title'], $translator->details($project));
        $this->assertSame([2 => ['title' => 'Translated title']], $translator->cards([$anotherProject]));
        Http::assertSentCount(3);
    }

    public function test_translation_check_queries_the_configured_libretranslate_server(): void
    {
        $url = 'http://127.0.0.1:5000';
        config(['services.libretranslate.url' => $url]);
        Http::preventStrayRequests();
        Http::fake([$url.'/translate' => Http::response(['translatedText' => ['Hello']])]);

        $this->artisan('translation:check')
            ->expectsOutput('LibreTranslate returned a Persian-to-English translation: Hello')
            ->assertSuccessful();

        Http::assertSent(fn (Request $request) => $request['q'] === ['سلام']);
    }

    public function test_english_projects_reuse_translations_and_keep_the_original_description_markup(): void
    {
        config(['services.libretranslate.url' => null, 'services.google_translate.key' => 'test-key', 'cache.default' => 'array']);
        app()->setLocale('en');
        $translations = [
            'اجرای فونداسیون' => 'Foundation construction',
            'کارفرمای پروژه' => 'Project client',
            'شرح پروژه' => 'Project description',
            'متن برجسته' => 'Highlighted text',
            'خلاصه پروژه' => 'Project summary',
        ];

        Http::fake([
            PublicContentTranslations::ENDPOINT => fn (Request $request) => Http::response([
                'data' => ['translations' => array_map(
                    fn (string $text) => ['translatedText' => $translations[$text]],
                    $request['q'],
                )],
            ]),
        ]);

        $project = new Projects([
            'title' => 'اجرای فونداسیون',
            'client' => 'کارفرمای پروژه',
            'description' => '<p dir="rtl">شرح پروژه <strong>متن برجسته</strong> <img src="/img/example.jpg"></p>',
            'metadesc' => 'خلاصه پروژه',
            'active' => true,
        ]);
        $project->id = 1;
        $translator = app(PublicContentTranslations::class);

        $this->assertSame('Foundation construction', $translator->cards([$project])[1]['title']);
        $details = $translator->details($project);

        $this->assertSame('Foundation construction', $details['title']);
        $this->assertSame('Project client', $details['client']);
        $this->assertSame('Project summary', $details['metadesc']);
        $this->assertSame(
            '<p dir="auto">Project description <strong>Highlighted text</strong> <img src="/img/example.jpg"></p>',
            $details['description'],
        );
        $this->assertSame($details, $translator->details($project));

        Http::assertSent(fn (Request $request) => $request->hasHeader('X-Goog-Api-Key', 'test-key')
            && $request['source'] === 'fa'
            && $request['target'] === 'en'
            && count($request['q']) === 4
            && array_diff($request['q'], ['کارفرمای پروژه', 'شرح پروژه', 'متن برجسته', 'خلاصه پروژه']) === []);
        Http::assertSentCount(2);
    }

    public function test_translation_is_skipped_for_persian_requests_and_unpublished_projects(): void
    {
        config(['services.libretranslate.url' => null, 'services.google_translate.key' => 'test-key', 'cache.default' => 'array']);
        Http::fake();
        $project = new Projects(['title' => 'اجرای فونداسیون', 'active' => true]);
        $project->id = 1;
        $translator = app(PublicContentTranslations::class);

        app()->setLocale('fa');
        $this->assertSame([], $translator->cards([$project]));

        app()->setLocale('en');
        $project->preview = true;
        $this->assertSame([], $translator->details($project));
        Http::assertNothingSent();
    }

    public function test_public_pages_can_read_cached_translations_without_requesting_missing_text(): void
    {
        $url = 'http://127.0.0.1:5000';
        config(['services.libretranslate.url' => $url, 'cache.default' => 'array']);
        app()->setLocale('en');
        Http::fake([$url.'/translate' => Http::response(['translatedText' => ['Foundation construction', 'شرح پروژه']])]);

        $project = new Projects([
            'title' => 'اجرای فونداسیون',
            'description' => '<p>شرح پروژه</p>',
            'active' => true,
        ]);
        $project->id = 1;
        $translator = app(PublicContentTranslations::class);

        $this->assertSame([], $translator->cards([$project], withSummary: true, fetchMissing: false));
        Http::assertNothingSent();

        $expected = [1 => ['title' => 'Foundation construction']];
        $this->assertSame($expected, $translator->cards([$project], withSummary: true));
        $this->assertSame($expected, $translator->cards([$project], withSummary: true, fetchMissing: false));
        $this->assertSame($expected[1], $translator->details($project, fetchMissing: false));
        Http::assertSentCount(1);
    }

    public function test_reviewed_project_content_is_used_on_cards_and_details_without_a_provider(): void
    {
        config(['services.libretranslate.url' => null, 'services.google_translate.key' => null, 'cache.default' => 'array']);
        app()->setLocale('en');
        Http::fake();

        $title = 'اجرای تعمیرات اوت فال پتروشیمی مبین';
        $project = new Projects([
            'title' => $title,
            'description' => '<p dir="rtl">تعمیرات سازه های بتنی اوت فال و هدر بی واحد آبگیر مجتمع پتروشیمی مبین انرژی خلیج فارس</p>'
                ."\n<p>&nbsp;</p>",
            'active' => true,
        ]);
        $project->id = 63;
        $translator = app(PublicContentTranslations::class);
        $summary = 'Repairs to the concrete structures of the outfall and Header B at the Mobin Energy Persian Gulf Petrochemical Complex water intake unit.';
        $expected = ['title' => 'Outfall Repairs at Mobin Petrochemical', 'summary' => $summary];

        $this->assertSame($expected, $translator->cards([$project], withSummary: true, fetchMissing: false)[63]);
        $this->assertStringContainsString('<p dir="auto">'.$summary.'</p>', $translator->details($project, fetchMissing: false)['description']);

        config(['services.libretranslate.url' => 'http://127.0.0.1:5000']);
        Cache::put('project-translation:libretranslate:fa:en:'.hash('sha256', $title), 'The implementation of the provisions');
        $this->assertSame($expected, $translator->cards([$project], withSummary: true, fetchMissing: false)[63]);
        Http::assertNothingSent();
    }

    public function test_an_api_failure_returns_the_original_content_fallback(): void
    {
        config(['services.libretranslate.url' => null, 'services.google_translate.key' => 'test-key', 'cache.default' => 'array']);
        app()->setLocale('en');
        Http::fake([PublicContentTranslations::ENDPOINT => Http::response([], 503)]);
        $project = new Projects(['title' => 'اجرای فونداسیون', 'active' => true]);
        $project->id = 1;
        $translator = app(PublicContentTranslations::class);

        $this->assertSame([], $translator->details($project));
        $this->assertSame([], $translator->details($project));
        Http::assertSentCount(1);
    }
}
