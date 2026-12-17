<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BlogTranslationsTest extends TestCase
{
    public function test_blog_pages_use_reviewed_and_warmed_text_without_calling_the_provider(): void
    {
        $this->withoutVite();
        $url = 'http://127.0.0.1:5000';
        config([
            'database.default' => 'blog_translations_test',
            'database.connections.blog_translations_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'cache.default' => 'array',
            'services.libretranslate.url' => $url,
        ]);

        foreach ([
            '2023_04_23_130420_create_blogs_table.php',
            '2023_04_24_145203_create_projects_table.php',
            '2023_05_12_202120_add_preview_ro_projects.php',
            '2023_05_12_202155_add_preview_ro_blogs.php',
            '2023_05_24_115948_add_metadesc_to_projects.php',
            '2023_05_24_120017_add_metadesc_to_blogs.php',
        ] as $migration) {
            (require database_path('migrations/'.$migration))->up();
        }

        $article = Blog::create([
            'title' => 'بتن مگر چیست؟ کاربردها و نکات اجرایی',
            'description' => '<p dir="rtl">شرح مقاله</p>',
            'metadesc' => 'خلاصه مقاله',
            'mainimg' => 'images/blog.jpg',
        ]);

        foreach (range(1, 4) as $index) {
            Blog::create([
                'title' => 'Article '.$index,
                'description' => 'Already in English.',
                'mainimg' => 'images/blog.jpg',
            ]);
        }

        $reviewedArticle = Blog::create([
            'title' => 'قالب بتن چیست و چه نقشی در اجرای سازه‌های بتنی دارد؟',
            'minidescription' => 'قالب بتن یکی از مهم‌ترین تجهیزات در اجرای سازه‌های بتنی است که وظیفه شکل‌دهی و حفظ بتن تا زمان سخت شدن را بر عهده دارد. انتخاب قالب مناسب می‌تواند کیفیت سطح بتن و دقت ابعاد سازه را افزایش دهد.',
            'description' => '<h3 dir="rtl">انواع قالب بتن</h3>'
                .'<p><strong>قالب فلزی</strong><br>قالب فلزی رایج‌ترین نوع قالب در پروژه‌های عمرانی است که به دلیل دوام بالا و امکان استفاده مجدد، محبوبیت زیادی دارد.</p>'
                .'<ul><li>امکان استفاده مجدد</li></ul>',
            'metadesc' => 'قالب بتن چیست؟ بررسی انواع قالب بتن، کاربردها و نکات اجرای قالب استاندارد در پروژه‌های ساختمانی و عمرانی.',
            'mainimg' => 'images/blog.jpg',
        ]);

        $english = ['شرح مقاله' => 'Article body', 'خلاصه مقاله' => 'Article metadata'];
        Http::preventStrayRequests();
        Http::fake([$url.'/translate' => fn ($request) => Http::response([
            'translatedText' => array_map(fn ($text) => $english[$text], $request['q']),
        ])]);

        $this->get('/en/blogs')->assertOk()->assertSee('Blinding Concrete and How to Use It');
        $this->get('/en/blogs/'.$article->id)->assertOk()->assertSee('شرح مقاله');
        $this->get('/blogs/'.$article->id)->assertOk()->assertSee('شرح مقاله');
        $this->get('/en/blogs/'.$reviewedArticle->id)
            ->assertOk()
            ->assertSee('What Is Concrete Formwork and How Does It Work?')
            ->assertSee('Formwork shapes fresh concrete and holds it in place until it hardens.')
            ->assertSee('Learn about the types and uses of concrete formwork')
            ->assertSee('<h3 dir="auto">Types of Concrete Formwork</h3>', false)
            ->assertSee('<strong>Metal formwork</strong><br>Metal formwork is widely used', false)
            ->assertSee('<li>Potential for reuse</li>', false)
            ->assertDontSee('قالب');
        $this->get('/blogs/'.$reviewedArticle->id)
            ->assertOk()
            ->assertSee('<h3 dir="rtl">انواع قالب بتن</h3>', false);
        Http::assertNothingSent();

        $this->artisan('translation:warm-projects')->assertSuccessful();
        Http::assertSentCount(2);

        $this->get('/en/blogs/'.$article->id)
            ->assertOk()
            ->assertSee('Blinding Concrete and How to Use It')
            ->assertSee('Article metadata')
            ->assertSee('<p dir="auto">Article body</p>', false);
        Http::assertSentCount(2);
    }
}
