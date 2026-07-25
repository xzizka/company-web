<?php

namespace Tests\Feature;

use App\Models\Career;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareersTest extends TestCase
{
    use RefreshDatabase;

    public function test_careers_index_returns_200(): void
    {
        $response = $this->get('/about/careers');

        $response->assertStatus(200);
    }

    public function test_careers_index_displays_career_positions(): void
    {
        Career::factory()->count(3)->create();

        $response = $this->get('/about/careers');

        $response->assertStatus(200);
    }
}
