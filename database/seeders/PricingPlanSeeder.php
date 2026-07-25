<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'description' => 'Perfect for small teams and startups getting started with cloud infrastructure management.',
                'price' => 299.00,
                'currency' => 'EUR',
                'billing_period' => 'month',
                'features' => [
                    'Up to 5 cloud accounts',
                    'Basic cost optimization alerts',
                    'Standard monitoring dashboards',
                    'Email support (48h response)',
                    'Community documentation access',
                ],
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Professional',
                'description' => 'The most popular choice for growing teams that need advanced cloud management capabilities.',
                'price' => 799.00,
                'currency' => 'EUR',
                'billing_period' => 'month',
                'features' => [
                    'Up to 25 cloud accounts',
                    'AI-powered cost optimization',
                    'Advanced monitoring and alerting',
                    'Priority support (4h response)',
                    'Custom dashboards and reports',
                    'API access and integrations',
                ],
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Enterprise',
                'description' => 'Full platform access for organizations with complex multi-cloud environments and compliance requirements.',
                'price' => 1999.00,
                'currency' => 'EUR',
                'billing_period' => 'month',
                'features' => [
                    'Unlimited cloud accounts',
                    'Full AI optimization suite',
                    'Dedicated infrastructure architect',
                    'Premium support (1h response, 24/7)',
                    'Custom compliance reporting',
                    'SSO and advanced RBAC',
                    'SLA-backed uptime guarantees',
                ],
                'is_popular' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Custom',
                'description' => 'Tailored solutions for organizations with unique requirements. Contact us to discuss your needs.',
                'price' => null,
                'currency' => 'EUR',
                'billing_period' => 'month',
                'features' => [
                    'Custom deployment options',
                    'On-premise and hybrid solutions',
                    'Dedicated engineering team',
                    'Custom SLA and support terms',
                    'White-label options available',
                    'Strategic technology advisory',
                ],
                'is_popular' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(
                ['slug' => Str::slug($plan['name'])],
                $plan + ['slug' => Str::slug($plan['name'])]
            );
        }
    }
}
