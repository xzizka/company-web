<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_404_page_renders_for_nonexistent_page(): void
    {
        $response = $this->get('/nonexistent-page-xyz');

        $response->assertStatus(404);
    }

    public function test_404_page_shows_not_found_message(): void
    {
        $response = $this->get('/nonexistent-page-xyz');

        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
    }
}
