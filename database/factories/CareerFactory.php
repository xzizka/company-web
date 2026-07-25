<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CareerFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'Senior Backend Engineer',
            'ML Infrastructure Engineer',
            'Frontend Engineer',
            'Product Manager',
            'Solutions Architect',
            'DevRel Engineer',
            'Senior DevOps Engineer',
            'Data Engineer',
        ]);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'department' => fake()->randomElement(['Engineering', 'Product', 'Marketing', 'Customer Success', 'Operations']),
            'location' => fake()->randomElement(['Dublin', 'Dublin / Remote', 'Remote (EU)', 'Dublin / Remote (EU)']),
            'type' => fake()->randomElement(['Full-time', 'Part-time', 'Contract']),
            'description' => fake()->paragraphs(3, true),
            'requirements' => fake()->words(7),
            'benefits' => fake()->words(6),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
