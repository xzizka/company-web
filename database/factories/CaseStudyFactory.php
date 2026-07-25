<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

class CaseStudyFactory extends Factory
{
    protected $model = CaseStudy::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(4);
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'client_name' => $this->faker->company(),
            'client_logo' => null,
            'industry' => $this->faker->randomElement(['Fintech', 'Healthcare', 'E-commerce', 'SaaS', 'Manufacturing']),
            'challenge' => $this->faker->paragraph(3),
            'solution' => $this->faker->paragraph(3),
            'results' => $this->faker->paragraph(2),
            'excerpt' => $this->faker->paragraph(1),
            'featured_image' => null,
            'technologies' => $this->faker->randomElements(['Laravel', 'React', 'Vue', 'Docker', 'Kubernetes', 'AWS'], 3),
            'is_published' => true,
            'is_featured' => $this->faker->boolean(20),
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['is_published' => true, 'published_at' => $this->faker->dateTimeBetween('-3 months', 'now')]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false, 'published_at' => null]);
    }
}
