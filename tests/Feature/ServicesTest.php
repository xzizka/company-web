<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_returns_200(): void
    {
        Service::factory()->count(3)->create();

        $response = $this->get('/services');

        $response->assertStatus(200);
    }

    public function test_services_show_returns_200_for_valid_slug(): void
    {
        Service::factory()->create(['slug' => 'ai-compute']);

        $response = $this->get('/services/ai-compute');

        $response->assertStatus(200);
    }

    public function test_services_show_returns_404_for_invalid_slug(): void
    {
        $response = $this->get('/services/nonexistent-service');

        $response->assertStatus(404);
    }
}
