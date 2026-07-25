<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RssTest extends TestCase
{
    use RefreshDatabase;

    public function test_rss_feed_returns_200(): void
    {
        $response = $this->get('/rss');

        $response->assertStatus(200);
    }

    public function test_rss_feed_contains_xml(): void
    {
        $response = $this->get('/rss');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
    }
}
