<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->randomElement(['CTO', 'VP Engineering', 'Head of AI', 'Lead Developer', 'Product Manager']),
            'company' => fake()->company(),
            'content' => fake()->paragraph(),
            'rating' => fake()->numberBetween(3, 5),
            'avatar' => '/images/testimonials/' . fake()->uuid() . '.jpg',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
