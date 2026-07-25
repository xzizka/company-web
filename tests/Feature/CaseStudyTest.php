<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CaseStudyTest extends TestCase
{
    use RefreshDatabase;

    public function test_case_studies_index_returns_200(): void
    {
        $response = $this->get('/case-studies');

        $response->assertStatus(200);
    }

    public function test_case_studies_index_displays_case_studies(): void
    {
        CaseStudy::factory()->published()->count(3)->create();

        $response = $this->get('/case-studies');

        $response->assertStatus(200);
    }

    public function test_case_study_show_returns_200_for_valid_slug(): void
    {
        CaseStudy::factory()->published()->create(['slug' => 'fintech-case-study']);

        $response = $this->get('/case-studies/fintech-case-study');

        $response->assertStatus(200);
    }

    public function test_case_study_show_returns_404_for_invalid_slug(): void
    {
        $response = $this->get('/case-studies/nonexistent');

        $response->assertStatus(404);
    }
}
