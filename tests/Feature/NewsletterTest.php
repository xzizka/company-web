<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_newsletter_subscription_stores_subscriber(): void
    {
        $response = $this->post('/newsletter', [
            'email' => 'subscriber@example.com',
            'name' => 'Jane Doe',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'subscriber@example.com',
            'name' => 'Jane Doe',
        ]);
    }

    public function test_newsletter_subscription_requires_email(): void
    {
        $response = $this->post('/newsletter', [
            'name' => 'Jane Doe',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_newsletter_subscription_requires_valid_email(): void
    {
        $response = $this->post('/newsletter', [
            'email' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_newsletter_subscription_prevents_duplicates(): void
    {
        NewsletterSubscriber::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post('/newsletter', [
            'email' => 'existing@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
