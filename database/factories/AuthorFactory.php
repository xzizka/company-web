<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AuthorFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement(['Engineer', 'Product Manager', 'CTO', 'Developer Advocate', 'Technical Writer']),
            'bio' => fake()->paragraph(),
            'avatar' => '/images/authors/' . fake()->uuid() . '.jpg',
            'linkedin' => fake()->url('https://linkedin.com'),
            'twitter' => fake()->url('https://twitter.com'),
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
