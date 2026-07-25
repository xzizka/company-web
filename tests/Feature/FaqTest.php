<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_returns_200(): void
    {
        $response = $this->get('/faq');

        $response->assertStatus(200);
    }

    public function test_faq_page_contains_questions(): void
    {
        $response = $this->get('/faq');

        $response->assertStatus(200);
        $response->assertSee('Frequently Asked');
    }
}
