<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'cloud', 'color' => '#3B82F6'],
            ['name' => 'kubernetes', 'color' => '#326CE5'],
            ['name' => 'docker', 'color' => '#2496ED'],
            ['name' => 'terraform', 'color' => '#7B42BC'],
            ['name' => 'aws', 'color' => '#FF9900'],
            ['name' => 'azure', 'color' => '#0078D4'],
            ['name' => 'machine-learning', 'color' => '#8B5CF6'],
            ['name' => 'devops', 'color' => '#10B981'],
            ['name' => 'ci-cd', 'color' => '#06B6D4'],
            ['name' => 'infrastructure', 'color' => '#F59E0B'],
            ['name' => 'security', 'color' => '#EF4444'],
            ['name' => 'compliance', 'color' => '#DC2626'],
            ['name' => 'monitoring', 'color' => '#14B8A6'],
            ['name' => 'serverless', 'color' => '#F97316'],
            ['name' => 'ai', 'color' => '#A855F7'],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => Str::slug($tag['name'])],
                array_merge($tag, [
                    'slug' => Str::slug($tag['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
