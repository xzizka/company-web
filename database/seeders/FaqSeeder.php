<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How does NexusCore pricing work?',
                'answer' => 'NexusCore offers tiered pricing based on the number of cloud accounts, features, and support level you need. Our Starter plan begins at €299/month for up to 5 cloud accounts, while our Professional plan at €799/month includes advanced features like AI-powered optimization and custom dashboards. Enterprise plans start at €1,999/month with dedicated support and custom SLAs. All plans include a 14-day free trial with full feature access.',
                'category' => 'Billing',
                'sort_order' => 1,
            ],
            [
                'question' => 'Is there a free trial available?',
                'answer' => 'Yes, we offer a 14-day free trial on all our plans with full feature access — no credit card required. During the trial, you can connect your cloud accounts, explore the platform, and see the value NexusCore delivers before committing. If you need more time to evaluate, our sales team can extend your trial period.',
                'category' => 'Billing',
                'sort_order' => 2,
            ],
            [
                'question' => 'What kind of support do you provide?',
                'answer' => 'Support varies by plan. Starter plans include email support with a 48-hour response time and access to our documentation and community forums. Professional plans include priority email support with a 4-hour response time during business hours. Enterprise customers receive 24/7 premium support with a 1-hour response time, a dedicated account manager, and a named technical architect. All customers have access to our comprehensive documentation, video tutorials, and knowledge base.',
                'category' => 'Support',
                'sort_order' => 3,
            ],
            [
                'question' => 'How does cloud migration work with NexusCore?',
                'answer' => 'Our cloud migration process begins with a comprehensive assessment of your current infrastructure, identifying dependencies, risks, and optimization opportunities. We then develop a detailed migration plan with clear milestones and rollback procedures. Our team handles the migration execution, including data transfer, application reconfiguration, DNS cutover, and post-migration validation. For complex migrations, we implement a phased approach with parallel running periods to ensure zero downtime. Most migrations are completed within 4-12 weeks depending on complexity.',
                'category' => 'Technical',
                'sort_order' => 4,
            ],
            [
                'question' => 'What uptime guarantees do you offer?',
                'answer' => 'Our platform is built on highly available infrastructure with redundancy across multiple availability zones. Starter and Professional plans include a 99.9% uptime SLA for the NexusCore platform. Enterprise plans include a 99.99% uptime SLA with financial credits for any downtime exceeding the agreed threshold. Our managed services SLA for client infrastructure is also 99.99% with dedicated incident response. We publish real-time status updates at status.nexuscore.io.',
                'category' => 'Technical',
                'sort_order' => 5,
            ],
            [
                'question' => 'How do you handle security and data protection?',
                'answer' => 'Security is foundational to everything we build. NexusCore is SOC2 Type II certified and GDPR compliant. All data is encrypted at rest (AES-256) and in transit (TLS 1.3). We implement strict access controls with RBAC and audit logging for all administrative actions. Our infrastructure runs in ISO 27001 certified data centers, and we undergo regular third-party penetration testing. We never access your cloud resources directly — our platform uses read-only API integrations and never stores your cloud credentials.',
                'category' => 'Security',
                'sort_order' => 6,
            ],
            [
                'question' => 'Where is my data stored and processed?',
                'answer' => 'By default, all data is stored and processed in our EU-based infrastructure hosted in Ireland (AWS eu-west-1). For clients with specific data residency requirements, we can deploy to other regions including US East (Virginia), Asia Pacific (Singapore), or UK (London). Metadata and configuration data are stored in encrypted databases with automated backups and cross-region replication for disaster recovery. We comply with GDPR data residency requirements and can execute data processing agreements as needed.',
                'category' => 'Technical',
                'sort_order' => 7,
            ],
            [
                'question' => 'What integrations do you support?',
                'answer' => 'NexusCore integrates natively with all major cloud providers (AWS, Azure, Google Cloud), CI/CD platforms (GitHub Actions, GitLab CI, Jenkins, CircleCI), infrastructure as code tools (Terraform, Pulumi, Ansible), container orchestration (Kubernetes, Docker Swarm), monitoring systems (Prometheus, Grafana, Datadog, New Relic), and communication tools (Slack, Microsoft Teams, PagerDuty). We also provide a comprehensive REST API and webhooks for custom integrations. Enterprise customers can request custom integrations through their account manager.',
                'category' => 'Technical',
                'sort_order' => 8,
            ],
            [
                'question' => 'Do you offer Service Level Agreements (SLAs)?',
                'answer' => 'Yes, all paid plans include an SLA covering platform availability, support response times, and data durability. Our standard SLA guarantees 99.9% platform uptime for Starter and Professional plans, and 99.99% for Enterprise plans. Support response time SLAs range from 48 hours (Starter) to 1 hour (Enterprise). Enterprise SLAs include financial credits for any breaches, with up to 25% monthly credit for extended downtime. Custom SLA terms are available for Enterprise customers with specific requirements.',
                'category' => 'Billing',
                'sort_order' => 9,
            ],
            [
                'question' => 'How do I get started with NexusCore?',
                'answer' => 'Getting started is straightforward: sign up for a free trial at nexuscore.io, connect your first cloud account through our guided onboarding flow (takes about 5 minutes), and NexusCore will immediately begin discovering your resources and providing insights. Our platform includes interactive tutorials and contextual help to guide you through key features. For Enterprise customers, we provide a dedicated onboarding specialist who will set up your environment, configure custom policies, and train your team. Most customers see their first actionable insights within hours of connecting their cloud accounts.',
                'category' => 'General',
                'sort_order' => 10,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
