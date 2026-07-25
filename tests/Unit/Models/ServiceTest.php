<?php

namespace Tests\Unit\Models;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_scope_returns_only_active_services(): void
    {
        Service::factory()->create(['name' => 'Active Service', 'is_active' => true, 'sort_order' => 1]);
        Service::factory()->inactive()->create(['name' => 'Inactive Service', 'sort_order' => 2]);
        Service::factory()->create(['name' => 'Another Active', 'is_active' => true, 'sort_order' => 0]);

        $active = Service::active()->get();

        $this->assertCount(2, $active);
        $this->assertEquals('Another Active', $active->first()->name);
        $this->assertEquals('Active Service', $active->last()->name);
    }

    public function test_active_scope_orders_by_sort_order(): void
    {
        Service::factory()->create(['sort_order' => 10]);
        Service::factory()->create(['sort_order' => 1]);
        Service::factory()->create(['sort_order' => 5]);

        $active = Service::active()->get();

        $this->assertEquals(1, $active->first()->sort_order);
        $this->assertEquals(5, $active->second()->sort_order);
        $this->assertEquals(10, $active->last()->sort_order);
    }

    public function test_features_are_cast_to_array(): void
    {
        $service = Service::factory()->create([
            'features' => ['Feature One', 'Feature Two', 'Feature Three'],
        ]);

        $this->assertIsArray($service->features);
        $this->assertCount(3, $service->features);
        $this->assertContains('Feature One', $service->features);
    }

    public function test_features_cast_from_json_string(): void
    {
        $service = Service::factory()->create([
            'features' => json_encode(['Scalable', 'Secure']),
        ]);

        $this->assertIsArray($service->features);
        $this->assertCount(2, $service->features);
    }

    public function test_slug_is_used_for_route_key(): void
    {
        $this->assertEquals('slug', (new Service)->getRouteKeyName());
    }
}
