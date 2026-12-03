<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use Tests\TestCase;

class PublicLanguageTest extends TestCase
{
    public function test_visitors_can_switch_the_current_page_between_english_and_persian(): void
    {
        $this->withoutVite();

        $this->get('/en/about')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr"', false)
            ->assertSee('About Us')
            ->assertSee('href="'.url('/about').'" lang="fa" hreflang="fa"', false);

        $this->get('/about')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('درباره ما')
            ->assertSee('href="'.url('/en/about').'" lang="en" hreflang="en"', false);
    }

    public function test_switching_language_preserves_the_article_search_and_page(): void
    {
        $this->withoutVite();

        $this->get('/en/blogs?q=concrete&page=2')
            ->assertOk()
            ->assertSee('action="'.url('/en/blogs').'"', false)
            ->assertSee('href="'.url('/blogs').'?q=concrete&amp;page=2" lang="fa"', false);
    }

    public function test_order_validation_keeps_the_english_form_and_messages(): void
    {
        $this->withoutVite();
        $this->withoutMiddleware(VerifyCsrfToken::class);

        $this->get('/en/client_orders/create')
            ->assertOk()
            ->assertSee('action="'.url('/en/client_orders').'"', false);

        $this->from('/en/client_orders/create')->post('/en/client_orders', [])
            ->assertRedirect('/en/client_orders/create')
            ->assertSessionHasErrors(['name' => 'The Name field is required.']);
    }

    public function test_admin_sign_in_is_outside_the_public_language_switch(): void
    {
        $this->withoutVite();

        $this->get('/en')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr"', false);

        $this->get('/admin')
            ->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertDontSee('hreflang=');

        $this->get('/en/admin')->assertNotFound();
    }
}
