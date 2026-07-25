<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Dr. Klaus Richter',
                'role' => 'VP of Engineering',
                'company' => 'TechVentures GmbH',
                'content' => 'NexusCore transformed our cloud infrastructure from a costly, fragmented mess into a well-orchestrated system. Within three months of onboarding, we reduced our cloud spending by 35% while improving application performance by 20%. Their team didn\'t just hand us a dashboard — they embedded with our engineers and taught us how to think about cloud efficiency long-term.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Michelle O\'Donovan',
                'role' => 'Chief Information Officer',
                'company' => 'GlobalFinance Corp',
                'content' => 'In financial services, security and compliance aren\'t optional — they\'re existential. NexusCore Shield gave us real-time visibility into our compliance posture across SOC2 and PCI DSS, and their automated response playbooks have already prevented two potential incidents. The peace of mind alone is worth the investment.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Dr. Arjun Mehta',
                'role' => 'Head of Data Science',
                'company' => 'HealthAI Systems',
                'content' => 'Moving ML models from research notebooks to production used to take our team weeks. With NexusCore AI Engine, we deployed our first model in under two days. The experiment tracking and model registry features alone saved us countless hours of debugging. The platform handles the infrastructure complexity so our data scientists can focus on building better models.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sophie Laurent',
                'role' => 'Engineering Director',
                'company' => 'RetailPro International',
                'content' => 'We approached NexusCore with a challenge: migrate our entire e-commerce platform to Kubernetes across three regions with zero downtime. Their team designed a flawless migration strategy and executed it flawlessly. What impressed me most was their transparency — they communicated every risk and milestone clearly, and delivered on every promise.',
                'rating' => 5,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Tom Hartley',
                'role' => 'CTO',
                'company' => 'DataFlow Analytics',
                'content' => 'The NexusCore team has an exceptional ability to translate complex technical problems into clear, actionable solutions. They helped us design a multi-tenant Kubernetes platform that serves thousands of concurrent analytics jobs, and their DevOps consulting transformed our deployment process from a weekly nightmare to a daily confidence.',
                'rating' => 5,
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Elena Petrova',
                'role' => 'Director of IT Operations',
                'company' => 'GreenEnergy Solutions',
                'content' => 'We needed a partner who understood both the technical and regulatory complexities of operating critical infrastructure in the energy sector. NexusCore delivered a compliance-ready cloud platform that meets ISO 27001 requirements while giving our team the agility to innovate. Their 24/7 managed services have been rock-solid since day one.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
