<?php

namespace Database\Factories;

use App\Models\BlogArticle;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogArticleFactory extends Factory
{
    protected $model = BlogArticle::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(4);
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'content' => '<p>' . implode('</p><p>', $this->faker->paragraphs(5)) . '</p>',
            'excerpt' => $this->faker->paragraph(1),
            'featured_image' => null,
            'category_id' => Category::factory(),
            'author_id' => Author::factory(),
            'meta_title' => $title,
            'meta_description' => $this->faker->sentence(10),
            'is_published' => true,
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'views_count' => $this->faker->numberBetween(0, 5000),
            'reading_time' => $this->faker->numberBetween(3, 15),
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
