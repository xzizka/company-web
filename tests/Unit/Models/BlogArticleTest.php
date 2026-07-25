<?php

namespace Tests\Unit\Models;

use App\Models\BlogArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_post_has_category_field(): void
    {
        $post = BlogArticle::factory()->create(['category' => 'technology']);

        $this->assertEquals('technology', $post->category);
    }

    public function test_blog_post_has_author_field(): void
    {
        $post = BlogArticle::factory()->create(['author' => 'John Doe']);

        $this->assertEquals('John Doe', $post->author);
    }

    public function test_blog_post_has_tags_field(): void
    {
        $post = BlogArticle::factory()->create(['tags' => 'laravel,php,web']);

        $this->assertEquals('laravel,php,web', $post->tags);
    }

    public function test_published_scope_filters_unpublished_posts(): void
    {
        BlogArticle::factory()->published()->create(['title' => 'Published Post 1']);
        BlogArticle::factory()->published()->create(['title' => 'Published Post 2']);
        BlogArticle::factory()->draft()->create(['title' => 'Draft Post']);

        $published = BlogArticle::published()->get();

        $this->assertCount(2, $published);
        $this->assertDatabaseCount('blog_articles', 3);
        $this->assertDatabaseHas('blog_articles', ['title' => 'Published Post 1', 'is_published' => true]);
        $this->assertDatabaseHas('blog_articles', ['title' => 'Draft Post', 'is_published' => false]);
    }

    public function test_slug_is_used_for_route_key(): void
    {
        $post = BlogArticle::factory()->create(['slug' => 'my-test-post']);

        $this->assertEquals('slug', (new BlogArticle)->getRouteKeyName());
    }

    public function test_blog_post_is_casted_correctly(): void
    {
        $post = BlogArticle::factory()->create([
            'published_at' => now(),
            'is_published' => true,
        ]);

        $this->assertIsBool($post->is_published);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $post->published_at);
    }
}
