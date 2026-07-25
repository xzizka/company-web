<?php

namespace Tests\Feature;

use App\Models\BlogArticle;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_services_endpoint_returns_json(): void
    {
        Service::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/services');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'slug', 'short_description', 'icon', 'features'],
            ],
        ]);
    }

    public function test_api_services_show_returns_json(): void
    {
        Service::factory()->create(['slug' => 'ai-compute']);

        $response = $this->getJson('/api/v1/services/ai-compute');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'slug', 'description'],
        ]);
    }

    public function test_api_services_show_returns_404_for_invalid_slug(): void
    {
        $response = $this->getJson('/api/v1/services/nonexistent');

        $response->assertStatus(404);
    }

    public function test_api_blog_endpoint_returns_json(): void
    {
        BlogArticle::factory()->published()->count(3)->create();

        $response = $this->getJson('/api/v1/blog');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'slug', 'excerpt', 'category', 'author', 'published_at'],
            ],
        ]);
    }

    public function test_api_blog_show_returns_json(): void
    {
        BlogArticle::factory()->published()->create(['slug' => 'my-api-post']);

        $response = $this->getJson('/api/v1/blog/my-api-post');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'title', 'slug', 'content'],
        ]);
    }

    public function test_api_blog_show_returns_404_for_invalid_slug(): void
    {
        $response = $this->getJson('/api/v1/blog/nonexistent');

        $response->assertStatus(404);
    }
}
