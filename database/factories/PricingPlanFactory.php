<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PricingPlanFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Starter', 'Professional', 'Business', 'Enterprise', 'Team', 'Growth']);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 29, 999),
            'currency' => fake()->randomElement(['EUR', 'USD']),
            'billing_period' => fake()->randomElement(['month', 'year']),
            'features' => fake()->words(6),
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_popular' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
