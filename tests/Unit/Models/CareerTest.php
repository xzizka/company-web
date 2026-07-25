<?php

namespace Tests\Unit\Models;

use App\Models\Career;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_scope_returns_only_active_careers(): void
    {
        Career::factory()->create(['is_active' => true, 'sort_order' => 1]);
        Career::factory()->inactive()->create(['sort_order' => 2]);
        Career::factory()->create(['is_active' => true, 'sort_order' => 0]);

        $active = Career::active()->get();

        $this->assertCount(2, $active);
    }

    public function test_requirements_are_cast_to_array(): void
    {
        $career = Career::factory()->create([
            'requirements' => ['PHP', 'Laravel', 'MySQL'],
        ]);

        $this->assertIsArray($career->requirements);
        $this->assertCount(3, $career->requirements);
        $this->assertContains('PHP', $career->requirements);
    }

    public function test_benefits_are_cast_to_array(): void
    {
        $career = Career::factory()->create([
            'benefits' => ['Health Insurance', 'Remote Work', 'Stock Options'],
        ]);

        $this->assertIsArray($career->benefits);
        $this->assertCount(3, $career->benefits);
        $this->assertContains('Health Insurance', $career->benefits);
    }

    public function test_slug_is_used_for_route_key(): void
    {
        $this->assertEquals('slug', (new Career)->getRouteKeyName());
    }
}
