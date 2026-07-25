<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_200(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_home_page_contains_company_name(): void
    {
        $response = $this->get('/');

        $response->assertSee('NexusCore');
    }

    public function test_home_page_contains_hero_text(): void
    {
        $response = $this->get('/');

        $response->assertSee('Intelligent Infrastructure');
        $response->assertSee('AI Era');
    }
}
