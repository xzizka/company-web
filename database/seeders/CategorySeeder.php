<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cloud Computing',
                'description' => 'Exploring cloud architecture, multi-cloud strategies, and cloud-native development patterns for modern enterprises.',
                'color' => '#3B82F6',
                'sort_order' => 1,
            ],
            [
                'name' => 'DevOps & Automation',
                'description' => 'Best practices for CI/CD pipelines, infrastructure automation, and streamlining development workflows.',
                'color' => '#10B981',
                'sort_order' => 2,
            ],
            [
                'name' => 'AI & Machine Learning',
                'description' => 'Insights into artificial intelligence, machine learning operations, and deploying AI at enterprise scale.',
                'color' => '#8B5CF6',
                'sort_order' => 3,
            ],
            [
                'name' => 'Security & Compliance',
                'description' => 'Enterprise security strategies, compliance frameworks, and protecting critical infrastructure.',
                'color' => '#EF4444',
                'sort_order' => 4,
            ],
            [
                'name' => 'Kubernetes & Containers',
                'description' => 'Container orchestration, microservices architecture, and managing workloads at scale with Kubernetes.',
                'color' => '#06B6D4',
                'sort_order' => 5,
            ],
            [
                'name' => 'Infrastructure as Code',
                'description' => 'Declarative infrastructure management, Terraform, Pulumi, and immutable infrastructure patterns.',
                'color' => '#F59E0B',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                array_merge($category, [
                    'slug' => Str::slug($category['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
