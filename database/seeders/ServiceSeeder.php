<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cloud Infrastructure Management',
                'short_description' => 'Enterprise-grade cloud solutions designed for scalability, resilience, and performance across multi-cloud environments.',
                'description' => '<p>NexusCore Technologies delivers enterprise-grade cloud infrastructure management that transforms how organizations deploy, manage, and scale their digital operations. Our platform provides unified visibility across AWS, Azure, and Google Cloud, enabling your team to make data-driven decisions about resource allocation, cost optimization, and performance tuning from a single pane of glass.</p>

<p>Our cloud management platform leverages intelligent automation to handle routine infrastructure tasks while providing deep analytics on resource utilization, spending patterns, and capacity forecasting. With real-time monitoring across all your cloud accounts, you gain immediate insight into performance bottlenecks, security vulnerabilities, and opportunities for cost reduction. Our FinOps dashboard alone has helped clients reduce cloud spending by an average of 32% within the first quarter.</p>

<p>Whether you are running a handful of workloads or managing thousands of services across multiple regions, NexusCore scales seamlessly to meet your needs. Our platform integrates natively with popular DevOps tools like Terraform, Ansible, and Pulumi, and our dedicated cloud architects work alongside your team to design and implement architectures that align with your business objectives while maintaining compliance with industry standards.</p>',
                'icon' => 'cloud',
                'features' => [
                    'Multi-cloud management across AWS, Azure, and GCP',
                    'Real-time cost optimization and FinOps dashboard',
                    'Automated resource provisioning and scaling',
                    'Integrated monitoring with intelligent alerting',
                    'Compliance reporting for SOC2, HIPAA, and GDPR',
                    'Dedicated cloud architect support',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'AI/ML Platform Development',
                'short_description' => 'Custom AI platforms built for enterprise-scale machine learning deployment, from model training to production inference.',
                'description' => '<p>NexusCore builds custom AI and machine learning platforms that enable enterprises to harness the full potential of artificial intelligence at scale. Our end-to-end solutions cover everything from data preparation and model training to deployment and ongoing monitoring, providing a complete MLOps framework that accelerates your path from prototype to production.</p>

<p>Our AI/ML platform development service begins with a comprehensive assessment of your data infrastructure, existing models, and business objectives. We then design and build a tailored platform that integrates seamlessly with your data pipelines, feature stores, and model registries. Whether you are working with structured tabular data, natural language processing, computer vision, or reinforcement learning, our platform provides the compute resources, orchestration, and tooling your data science teams need to iterate quickly and deploy confidently.</p>

<p>Production readiness is at the core of every platform we build. Our solutions include automated model validation, A/B testing infrastructure, canary deployments, and real-time model performance monitoring with drift detection. We have helped organizations across finance, healthcare, and manufacturing deploy hundreds of models into production, reducing time-to-deployment by an average of 60% while improving model reliability and reducing operational overhead.</p>',
                'icon' => 'brain',
                'features' => [
                    'Custom MLOps platform design and development',
                    'Automated model training and validation pipelines',
                    'GPU cluster management for distributed training',
                    'Model registry with versioning and lineage tracking',
                    'Real-time inference endpoints with auto-scaling',
                    'Model drift detection and automated retraining',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'DevOps & CI/CD Consulting',
                'short_description' => 'Streamlined development workflows and automated delivery pipelines that accelerate your software delivery lifecycle.',
                'description' => '<p>NexusCore\'s DevOps and CI/CD consulting practice helps organizations transform their software delivery processes from slow, error-prone manual workflows into fast, reliable automated pipelines. We work with your engineering teams to implement industry best practices in continuous integration, continuous delivery, and infrastructure automation, reducing deployment cycles from weeks to hours while dramatically improving code quality and system reliability.</p>

<p>Our approach begins with a thorough assessment of your current development workflows, tooling, and team practices. We then design a tailored DevOps transformation roadmap that addresses your specific challenges, whether that involves migrating from a monolithic architecture to microservices, implementing GitOps practices, establishing infrastructure as code standards, or building comprehensive testing and security scanning into your pipelines. Our consultants bring hands-on experience with leading tools including GitHub Actions, GitLab CI, Jenkins, ArgoCD, and Flux.</p>

<p>Beyond tooling, we focus on building a culture of engineering excellence within your organization. This includes establishing clear deployment strategies, implementing observability best practices with distributed tracing and centralized logging, and creating runbooks and incident response procedures that empower your teams to operate with confidence. Our clients typically see a 40% reduction in deployment failures and a 70% improvement in mean time to recovery after completing our DevOps transformation program.</p>',
                'icon' => 'git-branch',
                'features' => [
                    'CI/CD pipeline design and implementation',
                    'GitOps workflows with ArgoCD or Flux',
                    'Infrastructure as Code with Terraform and Pulumi',
                    'Container image scanning and security integration',
                    'Observability stack setup (metrics, logs, traces)',
                    'DevOps culture coaching and training workshops',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Kubernetes & Container Orchestration',
                'short_description' => 'Expert container management at scale, from single-cluster deployments to multi-region Kubernetes federations.',
                'description' => '<p>NexusCore provides enterprise Kubernetes and container orchestration services that enable organizations to deploy, manage, and scale containerized applications with confidence. Our team of certified Kubernetes administrators and architects design clusters optimized for your specific workloads, whether you are running stateless microservices, data-intensive processing pipelines, or GPU-accelerated AI workloads.</p>

<p>We specialize in building production-grade Kubernetes environments with enterprise features including multi-tenancy, network policies, pod security standards, and automated certificate management. Our managed Kubernetes service handles cluster provisioning, upgrades, monitoring, and day-2 operations, freeing your engineering team to focus on building applications rather than managing infrastructure. We support all major managed Kubernetes services including EKS, AKS, and GKE, as well as self-hosted deployments using kubeadm, Rancher, or OpenShift.</p>

<p>For organizations with complex networking, security, or compliance requirements, we implement service mesh solutions using Istio or Linkerd, providing mTLS encryption, traffic management, and fine-grained access control across your service fleet. Our Kubernetes cost optimization service analyzes resource requests and limits across your clusters, identifying opportunities to rightsize workloads and leverage spot instances, typically reducing infrastructure costs by 25-40% without sacrificing performance or reliability.</p>',
                'icon' => 'container',
                'features' => [
                    'Managed Kubernetes on EKS, AKS, GKE, and on-premise',
                    'Multi-cluster federation and disaster recovery',
                    'Service mesh implementation with Istio or Linkerd',
                    'Automated cluster upgrades and security patching',
                    'Resource optimization and cost management',
                    'Custom operator development',
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Security & Compliance',
                'short_description' => 'Enterprise security solutions that protect your infrastructure and ensure compliance with industry regulations.',
                'description' => '<p>NexusCore delivers comprehensive security and compliance solutions designed specifically for cloud-native and AI-first organizations. Our security practice combines proactive threat detection, continuous compliance monitoring, and incident response capabilities to protect your critical assets while maintaining the agility your business demands. We understand that security cannot be an afterthought, which is why we integrate security practices into every layer of your technology stack.</p>

<p>Our security assessment and hardening service provides a thorough evaluation of your cloud infrastructure, container environments, and application code against industry benchmarks including CIS, NIST, and ISO 27001. We identify misconfigurations, excessive permissions, exposed secrets, and architectural vulnerabilities, then implement automated remediation using tools like Open Policy Agent, Falco, and custom security policies. Our continuous compliance monitoring dashboards give your security and audit teams real-time visibility into your compliance posture across SOC2, HIPAA, GDPR, and PCI DSS frameworks.</p>

<p>For organizations handling sensitive data or operating in regulated industries, we implement zero-trust architecture patterns including identity-aware proxies, mutual TLS between all services, and fine-grained access policies enforced at the network level. Our security operations center (SOC) provides 24/7 threat monitoring and incident response, with an average detection time of under 15 minutes and full incident response plans tailored to your organization\'s specific threat landscape.</p>',
                'icon' => 'shield',
                'features' => [
                    'Comprehensive security assessments and penetration testing',
                    'Continuous compliance monitoring (SOC2, HIPAA, GDPR, PCI DSS)',
                    'Zero-trust architecture design and implementation',
                    'Container and Kubernetes security hardening',
                    'Secrets management and rotation automation',
                    '24/7 security operations center (SOC) and incident response',
                ],
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Managed Services & Support',
                'short_description' => 'Round-the-clock monitoring, management, and support for your critical cloud infrastructure and AI workloads.',
                'description' => '<p>NexusCore Managed Services provides continuous monitoring, management, and optimization of your cloud infrastructure and AI workloads, ensuring maximum uptime, performance, and cost efficiency. Our managed services team operates on a follow-the-sun model with engineers based in Dublin, Singapore, and Austin, providing genuine 24/7/365 coverage for critical infrastructure events and incident response.</p>

<p>Our managed services offering includes proactive infrastructure monitoring with intelligent alerting that reduces noise by correlating events and suppressing false positives. We implement comprehensive observability stacks with metrics collection, centralized logging, distributed tracing, and custom dashboards tailored to your operational needs. Our team performs regular infrastructure reviews, capacity planning, and security audits, ensuring your environment remains optimized and secure as your business evolves.</p>

<p>For organizations running mission-critical AI workloads, our ML operations managed service includes model performance monitoring, automated retraining pipeline management, and SLA-backed inference endpoint availability. We maintain detailed runbooks for every component we manage, and our incident response process includes automated escalation paths, detailed post-incident reviews, and continuous improvement initiatives. Our clients consistently achieve 99.99% uptime for workloads under our management, with an average incident response time of under 8 minutes for P1 issues.</p>',
                'icon' => 'headset',
                'features' => [
                    '24/7/365 infrastructure monitoring and alerting',
                    'Proactive capacity planning and performance tuning',
                    'Automated incident detection and response',
                    'Regular security audits and compliance reviews',
                    'Dedicated account manager and technical lead',
                    'Guaranteed 99.99% uptime SLA',
                ],
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                array_merge($service, [
                    'slug' => Str::slug($service['name']),
                ])
            );
        }
    }
}
