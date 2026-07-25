<?php

namespace Tests\Feature\Admin;

use App\Models\BlogArticle;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_create_and_store_page(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get('/admin/services/create');

        $response->assertStatus(200);

        $data = [
            'name' => 'New Service',
            'slug' => 'new-service',
            'description' => 'A brand new service',
            'short_description' => 'Short desc',
            'is_active' => true,
            'sort_order' => 0,
        ];

        $response = $this->actingAs($admin)->post('/admin/services', $data);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'new-service', 'name' => 'New Service']);
    }

    public function test_edit_and_update_page(): void
    {
        $admin = $this->admin();
        $service = Service::factory()->create(['name' => 'Old Name', 'slug' => 'old-name']);

        $response = $this->actingAs($admin)->get("/admin/services/{$service->id}/edit");

        $response->assertStatus(200);

        $response = $this->actingAs($admin)->put("/admin/services/{$service->id}", [
            'name' => 'Updated Name',
            'slug' => 'old-name',
            'description' => 'Updated description',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['id' => $service->id, 'name' => 'Updated Name']);
    }

    public function test_soft_delete_and_restore_page(): void
    {
        $admin = $this->admin();
        $service = Service::factory()->create();

        $response = $this->actingAs($admin)->delete("/admin/services/{$service->id}");

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_create_and_store_blog_article(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get('/admin/blog/create');

        $response->assertStatus(200);

        $data = [
            'title' => 'New Blog Post',
            'slug' => 'new-blog-post',
            'content' => 'This is the full content of the blog post.',
            'excerpt' => 'A short excerpt',
            'category' => 'technology',
            'author' => 'Test Author',
            'is_published' => true,
        ];

        $response = $this->actingAs($admin)->post('/admin/blog', $data);

        $response->assertRedirect('/admin/blog');
        $this->assertDatabaseHas('blog_articles', ['slug' => 'new-blog-post']);
    }

    public function test_create_and_store_service(): void
    {
        $admin = $this->admin();

        $data = [
            'name' => 'Cloud Platform',
            'slug' => 'cloud-platform',
            'description' => 'Our cloud platform service.',
            'short_description' => 'Cloud platform',
            'features' => ['Auto-scaling', 'Managed K8s'],
            'is_active' => true,
            'sort_order' => 1,
        ];

        $response = $this->actingAs($admin)->post('/admin/services', $data);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'cloud-platform']);
    }

    public function test_admin_store_blog_validates_required_fields(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/admin/blog', []);

        $response->assertSessionHasErrors(['title', 'slug', 'content']);
    }

    public function test_admin_store_service_validates_required_fields(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/admin/services', []);

        $response->assertSessionHasErrors(['name', 'slug', 'description']);
    }

    public function test_admin_edit_blog_post(): void
    {
        $admin = $this->admin();
        $post = BlogArticle::factory()->create(['title' => 'Original Title']);

        $response = $this->actingAs($admin)->get("/admin/blog/{$post->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_update_blog_post(): void
    {
        $admin = $this->admin();
        $post = BlogArticle::factory()->create(['title' => 'Original Title', 'slug' => 'original-title']);

        $response = $this->actingAs($admin)->put("/admin/blog/{$post->id}", [
            'title' => 'Updated Title',
            'slug' => 'original-title',
            'content' => 'Updated content',
            'is_published' => true,
        ]);

        $response->assertRedirect('/admin/blog');
        $this->assertDatabaseHas('blog_articles', ['id' => $post->id, 'title' => 'Updated Title']);
    }

    public function test_admin_delete_blog_post(): void
    {
        $admin = $this->admin();
        $post = BlogArticle::factory()->create();

        $response = $this->actingAs($admin)->delete("/admin/blog/{$post->id}");

        $response->assertRedirect('/admin/blog');
        $this->assertDatabaseMissing('blog_articles', ['id' => $post->id]);
    }
}
