<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeamMemberFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'role' => fake()->randomElement(['CEO', 'CTO', 'VP Engineering', 'Senior Engineer', 'Product Manager', 'Designer', 'Developer Advocate']),
            'bio' => fake()->paragraph(),
            'avatar' => '/images/team/' . fake()->uuid() . '.jpg',
            'linkedin' => fake()->url('https://linkedin.com'),
            'twitter' => fake()->url('https://twitter.com'),
            'email' => fake()->unique()->safeEmail(),
            'sort_order' => fake()->numberBetween(0, 50),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
