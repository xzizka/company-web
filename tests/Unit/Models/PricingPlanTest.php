<?php

namespace Tests\Unit\Models;

use App\Models\PricingPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_scope_returns_only_active_plans(): void
    {
        PricingPlan::factory()->create(['is_active' => true, 'sort_order' => 1]);
        PricingPlan::factory()->inactive()->create(['sort_order' => 2]);
        PricingPlan::factory()->create(['is_active' => true, 'sort_order' => 0]);

        $active = PricingPlan::active()->get();

        $this->assertCount(2, $active);
    }

    public function test_active_scope_orders_by_sort_order(): void
    {
        PricingPlan::factory()->create(['sort_order' => 3]);
        PricingPlan::factory()->create(['sort_order' => 1]);
        PricingPlan::factory()->create(['sort_order' => 2]);

        $active = PricingPlan::active()->get();

        $this->assertEquals(1, $active->first()->sort_order);
        $this->assertEquals(2, $active->second()->sort_order);
        $this->assertEquals(3, $active->last()->sort_order);
    }

    public function test_price_is_cast_to_decimal(): void
    {
        $plan = PricingPlan::factory()->create(['price' => 299.99]);

        $this->assertIsString($plan->price);
        $this->assertEquals('299.99', $plan->price);
    }

    public function test_features_are_cast_to_array(): void
    {
        $plan = PricingPlan::factory()->create([
            'features' => ['Feature A', 'Feature B', 'Feature C'],
        ]);

        $this->assertIsArray($plan->features);
        $this->assertCount(3, $plan->features);
        $this->assertContains('Feature A', $plan->features);
    }

    public function test_is_popular_is_cast_to_boolean(): void
    {
        $plan = PricingPlan::factory()->popular()->create();

        $this->assertTrue($plan->is_popular);
        $this->assertIsBool($plan->is_popular);
    }

    public function test_slug_is_used_for_route_key(): void
    {
        $this->assertEquals('slug', (new PricingPlan)->getRouteKeyName());
    }
}
