<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_page_returns_200(): void
    {
        $response = $this->get('/pricing');

        $response->assertStatus(200);
    }

    public function test_pricing_page_shows_plans(): void
    {
        $response = $this->get('/pricing');

        $response->assertStatus(200);
        $response->assertSee('Starter');
        $response->assertSee('Professional');
        $response->assertSee('Business');
        $response->assertSee('Enterprise');
    }
}
