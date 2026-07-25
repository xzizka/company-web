<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_returns_200(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    public function test_contact_form_submission_stores_message(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Request a Demo',
            'message' => 'I would like to schedule a demo.',
        ];

        $response = $this->post('/contact', $data);

        $response->assertRedirect('/contact');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Request a Demo',
        ]);
    }

    public function test_contact_form_validation_requires_name(): void
    {
        $response = $this->post('/contact', [
            'email' => 'test@example.com',
            'subject' => 'Test',
            'message' => 'Hello',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_contact_form_validation_requires_email(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John',
            'subject' => 'Test',
            'message' => 'Hello',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_form_validation_requires_subject(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John',
            'email' => 'john@example.com',
            'message' => 'Hello',
        ]);

        $response->assertSessionHasErrors('subject');
    }

    public function test_contact_form_validation_requires_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John',
            'email' => 'john@example.com',
            'subject' => 'Test',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_contact_form_validation_requires_valid_email(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John',
            'email' => 'not-an-email',
            'subject' => 'Test',
            'message' => 'Hello',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
