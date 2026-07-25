<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'NexusCore Cloud',
                'tagline' => 'Intelligent cloud management for modern enterprises',
                'short_description' => 'A unified cloud management platform that provides visibility, automation, and optimization across all your cloud environments.',
                'description' => '<p>NexusCore Cloud is our flagship cloud management platform that brings together multi-cloud visibility, intelligent automation, and financial operations into a single, powerful dashboard. Designed for organizations managing complex cloud environments across AWS, Azure, and Google Cloud, NexusCore Cloud eliminates the silos between your cloud providers and gives your team a unified view of infrastructure health, costs, and security posture.</p>

<p>The platform provides real-time resource discovery and inventory across all connected cloud accounts, with automated tagging enforcement and policy compliance checking. Our AI-powered recommendations engine continuously analyzes your infrastructure patterns and provides actionable suggestions for cost optimization, performance improvements, and security hardening. Clients using NexusCore Cloud report an average 32% reduction in cloud spending within the first quarter of deployment.</p>

<p>NexusCore Cloud integrates seamlessly with your existing DevOps toolchain, including Terraform, Ansible, Kubernetes, and popular CI/CD platforms. Our API-first architecture enables custom integrations and workflow automation, while our role-based access control system ensures that team members have exactly the permissions they need. Whether you are a startup managing a handful of instances or an enterprise operating thousands of services across multiple regions, NexusCore Cloud scales to meet your needs.',
                'icon' => 'cloud',
                'features' => [
                    'Unified multi-cloud dashboard (AWS, Azure, GCP)',
                    'AI-powered cost optimization recommendations',
                    'Automated resource provisioning and lifecycle management',
                    'Real-time security posture monitoring',
                    'Custom dashboards and reporting',
                    'API-first architecture with 200+ integrations',
                ],
                'pricing_tiers' => [
                    [
                        'name' => 'Growth',
                        'price' => 299,
                        'billing_period' => 'month',
                        'description' => 'For growing teams managing multiple cloud accounts',
                    ],
                    [
                        'name' => 'Scale',
                        'price' => 799,
                        'billing_period' => 'month',
                        'description' => 'For organizations with complex multi-cloud needs',
                    ],
                    [
                        'name' => 'Enterprise',
                        'price' => 1999,
                        'billing_period' => 'month',
                        'description' => 'For large enterprises with advanced requirements',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'NexusCore AI Engine',
                'tagline' => 'Deploy AI models from prototype to production in minutes',
                'short_description' => 'A complete MLOps platform for building, training, and deploying machine learning models at enterprise scale.',
                'description' => '<p>NexusCore AI Engine is a comprehensive MLOps platform that streamlines the entire machine learning lifecycle, from data preparation and model experimentation to production deployment and monitoring. Built by practitioners who have deployed hundreds of models at scale, AI Engine addresses the real challenges that data science and engineering teams face when moving from Jupyter notebooks to reliable production systems.</p>

<p>The platform provides a collaborative experimentation environment where data scientists can track experiments, manage feature stores, and compare model performance across hundreds of runs. Our automated pipeline builder enables teams to create end-to-end ML pipelines with just a few clicks, including data validation, preprocessing, training, evaluation, and registration steps. Version control for models, data, and code ensures complete reproducibility and auditability of every model in production.</p>

<p>Production deployment with AI Engine is designed for reliability and performance. The platform supports multiple deployment strategies including real-time inference endpoints, batch prediction jobs, and edge deployment. Built-in model monitoring tracks prediction accuracy, data drift, and feature drift in real-time, automatically triggering alerts or retraining pipelines when performance degrades. Our inference engine is optimized for low-latency, high-throughput serving with support for model batching, caching, and auto-scaling based on demand.',
                'icon' => 'brain',
                'features' => [
                    'Collaborative experiment tracking and management',
                    'Automated ML pipeline orchestration',
                    'Feature store with versioning and point-in-time lookups',
                    'One-click model deployment to production',
                    'Real-time model monitoring and drift detection',
                    'Multi-framework support (PyTorch, TensorFlow, scikit-learn)',
                ],
                'pricing_tiers' => [
                    [
                        'name' => 'Starter',
                        'price' => 499,
                        'billing_period' => 'month',
                        'description' => 'For small teams getting started with MLOps',
                    ],
                    [
                        'name' => 'Professional',
                        'price' => 1299,
                        'billing_period' => 'month',
                        'description' => 'For teams with active ML production workloads',
                    ],
                    [
                        'name' => 'Enterprise',
                        'price' => 3499,
                        'billing_period' => 'month',
                        'description' => 'For organizations with large-scale ML operations',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'NexusCore Shield',
                'tagline' => 'Security and compliance without compromise',
                'short_description' => 'An integrated security and compliance platform that protects your cloud infrastructure and ensures regulatory compliance.',
                'description' => '<p>NexusCore Shield is an integrated security and compliance platform purpose-built for cloud-native and AI-first organizations. Shield provides continuous security monitoring, automated compliance checking, and incident response capabilities that protect your infrastructure across cloud providers, Kubernetes clusters, and application stacks. Our platform reduces security alert fatigue by correlating events across your environment and presenting actionable, prioritized findings.</p>

<p>The platform continuously scans your cloud infrastructure against industry benchmarks including CIS, NIST, and your organization\'s custom policies. Shield integrates with your CI/CD pipelines to catch security issues before they reach production, scanning container images for vulnerabilities, detecting exposed secrets in code repositories, and validating infrastructure-as-code templates against security best practices. Our compliance dashboards provide real-time visibility into your posture across SOC2, HIPAA, GDPR, and PCI DSS frameworks.</p>

<p>When security events occur, Shield provides automated response playbooks that can isolate compromised resources, revoke credentials, and initiate forensic data collection without human intervention. Our threat intelligence feeds are updated continuously and enriched with context from our managed security operations center. For organizations in regulated industries, Shield maintains detailed audit logs of all infrastructure changes and access events, providing the documentation needed for compliance audits and incident investigations.',
                'icon' => 'shield',
                'features' => [
                    'Continuous cloud security posture management',
                    'Automated compliance monitoring (SOC2, HIPAA, GDPR, PCI DSS)',
                    'Container image vulnerability scanning',
                    'Secrets detection in code repositories',
                    'Automated incident response playbooks',
                    'Comprehensive audit logging and reporting',
                ],
                'pricing_tiers' => [
                    [
                        'name' => 'Essentials',
                        'price' => 399,
                        'billing_period' => 'month',
                        'description' => 'Core security monitoring for small teams',
                    ],
                    [
                        'name' => 'Advanced',
                        'price' => 999,
                        'billing_period' => 'month',
                        'description' => 'Full security and compliance suite',
                    ],
                    [
                        'name' => 'Enterprise',
                        'price' => 2499,
                        'billing_period' => 'month',
                        'description' => 'Enterprise-grade with SOC support',
                    ],
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                array_merge($product, [
                    'slug' => Str::slug($product['name']),
                ])
            );
        }
    }
}
