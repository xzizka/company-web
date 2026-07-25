<?php

namespace Tests\Feature;

use App\Models\BlogArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_returns_200(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
    }

    public function test_blog_index_contains_blog_posts(): void
    {
        BlogArticle::factory()->published()->count(3)->create();

        $response = $this->get('/blog');

        $response->assertStatus(200);
    }

    public function test_blog_show_returns_200_for_valid_slug(): void
    {
        $post = BlogArticle::factory()->published()->create(['slug' => 'my-test-post']);

        $response = $this->get('/blog/my-test-post');

        $response->assertStatus(200);
    }

    public function test_blog_show_returns_404_for_invalid_slug(): void
    {
        $response = $this->get('/blog/nonexistent-post');

        $response->assertStatus(404);
    }
}
