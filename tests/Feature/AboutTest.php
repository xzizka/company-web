<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_returns_200(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
    }

    public function test_about_page_contains_team_members_section(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('NexusCore');
    }

    public function test_about_team_page_returns_200(): void
    {
        TeamMember::factory()->count(3)->create();

        $response = $this->get('/about/team');

        $response->assertStatus(200);
    }

    public function test_about_careers_page_returns_200(): void
    {
        $response = $this->get('/about/careers');

        $response->assertStatus(200);
    }
}
