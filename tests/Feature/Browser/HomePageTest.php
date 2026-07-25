<?php

namespace Tests\Feature\Browser;

use App\Models\BlogArticle;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_links_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Services');
        $response->assertSee('Solutions');
        $response->assertSee('Blog');
        $response->assertSee('About');
        $response->assertSee('Pricing');
        $response->assertSee('Contact');
    }

    public function test_dark_mode_toggle_exists_in_layout(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('darkMode');
        $response->assertSee('Toggle dark mode');
    }

    public function test_mobile_menu_button_exists_in_layout(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Toggle menu');
    }

    public function test_footer_contains_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('NexusCore Technologies');
        $response->assertSee('Privacy Policy');
        $response->assertSee('Terms of Service');
    }

    public function test_contact_form_in_contact_page(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('contact.store');
        $response->assertSee('name');
        $response->assertSee('email');
        $response->assertSee('message');
    }
}
