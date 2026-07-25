<?php

namespace Database\Seeders;

use App\Models\BlogArticle;
use App\Models\Category;
use App\Models\Author;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class BlogArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $authors = Author::all();
        $tags = Tag::all();

        $articles = [
            [
                'title' => 'How Kubernetes Is Transforming Enterprise Infrastructure in 2025',
                'slug' => 'kubernetes-enterprise-infrastructure-2025',
                'content' => $this->articleContent('kubernetes'),
                'excerpt' => 'Discover how Kubernetes has become the backbone of modern enterprise infrastructure, enabling organizations to deploy and scale applications with unprecedented agility.',
                'category_id' => $categories->where('slug', 'kubernetes-containers')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->first()->id,
                'reading_time' => 8,
            ],
            [
                'title' => 'Building a Comprehensive AI/ML Platform: Lessons from the Trenches',
                'slug' => 'building-ai-ml-platform-lessons',
                'content' => $this->articleContent('ai-ml-platform'),
                'excerpt' => 'Our engineering team shares practical insights from building enterprise AI platforms, covering model serving, GPU optimization, and production monitoring.',
                'category_id' => $categories->where('slug', 'ai-machine-learning')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'Priya Sharma')->first()?->id ?? $authors->first()->id,
                'reading_time' => 12,
            ],
            [
                'title' => 'Zero-Downtime Deployments: A Practical Guide to Blue-Green and Canary Strategies',
                'slug' => 'zero-downtime-deployments-guide',
                'content' => $this->articleContent('zero-downtime'),
                'excerpt' => 'Learn how to implement zero-downtime deployment strategies that keep your applications available while releasing new features and updates.',
                'category_id' => $categories->where('slug', 'devops-automation')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'James O\'Brien')->first()?->id ?? $authors->first()->id,
                'reading_time' => 10,
            ],
            [
                'title' => 'Cloud Security Best Practices: Protecting Your Infrastructure in 2025',
                'slug' => 'cloud-security-best-practices-2025',
                'content' => $this->articleContent('cloud-security'),
                'excerpt' => 'An in-depth look at the security measures every cloud-native organization should implement to protect their infrastructure and data.',
                'category_id' => $categories->where('slug', 'security-compliance')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'Marcus Thompson')->first()?->id ?? $authors->first()->id,
                'reading_time' => 9,
            ],
            [
                'title' => 'The Rise of Platform Engineering: Why Your Team Needs a Developer Platform',
                'slug' => 'rise-of-platform-engineering',
                'content' => $this->articleContent('platform-engineering'),
                'excerpt' => 'Platform engineering is revolutionizing how development teams build, deploy, and manage software. Here is why your organization should consider it.',
                'category_id' => $categories->where('slug', 'cloud-computing')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->first()->id,
                'reading_time' => 7,
            ],
            [
                'title' => 'Infrastructure as Code: Terraform vs Pulumi in Enterprise Environments',
                'slug' => 'terraform-vs-pulumi-enterprise',
                'content' => $this->articleContent('iac-comparison'),
                'excerpt' => 'A detailed comparison of Terraform and Pulumi for infrastructure as code in enterprise environments, with real-world trade-offs and recommendations.',
                'category_id' => $categories->where('slug', 'infrastructure-as-code')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'Marcus Thompson')->first()?->id ?? $authors->first()->id,
                'reading_time' => 11,
            ],
            [
                'title' => 'Observability at Scale: Building Effective Monitoring for Microservices',
                'slug' => 'observability-scale-microservices',
                'content' => $this->articleContent('observability'),
                'excerpt' => 'Learn how to implement comprehensive observability across distributed microservices architectures using metrics, logs, and traces.',
                'category_id' => $categories->where('slug', 'devops-automation')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'Priya Sharma')->first()?->id ?? $authors->first()->id,
                'reading_time' => 10,
            ],
            [
                'title' => 'Migrating Legacy Systems to the Cloud: A Step-by-Step Strategy',
                'slug' => 'migrating-legacy-cloud-strategy',
                'content' => $this->articleContent('cloud-migration'),
                'excerpt' => 'A comprehensive guide to migrating legacy applications and infrastructure to the cloud, including assessment, planning, and execution phases.',
                'category_id' => $categories->where('slug', 'cloud-computing')->first()?->id ?? $categories->first()->id,
                'author_id' => $authors->where('name', 'James O\'Brien')->first()?->id ?? $authors->first()->id,
                'reading_time' => 13,
            ],
        ];

        foreach ($articles as $index => $articleData) {
            $article = BlogArticle::create(array_merge($articleData, [
                'meta_title' => $articleData['title'],
                'meta_description' => $articleData['excerpt'],
                'is_published' => true,
                'published_at' => now()->subDays(30 - ($index * 4)),
                'views_count' => rand(100, 3000),
            ]));

            $tagIds = $tags->random(min(3, $tags->count()))->pluck('id')->toArray();
            $article->tags()->sync($tagIds);
        }
    }

    private function articleContent(string $topic): string
    {
        $contents = [
            'kubernetes' => '<p>Kubernetes has fundamentally changed how organizations think about application deployment and management. What started as Google\'s internal container orchestration system has become the de facto standard for running containerized workloads in production.</p><p>At NexusCore Technologies, we have seen a dramatic increase in enterprise Kubernetes adoption over the past year. Our platform now manages over 10,000 active Kubernetes clusters across our client base, processing millions of container scheduling decisions daily.</p><p>The key to successful Kubernetes adoption lies not just in the technology itself, but in the organizational practices that surround it. GitOps workflows, comprehensive monitoring, and well-defined disaster recovery procedures are essential components of a mature Kubernetes strategy.</p><p>Looking ahead, we are seeing exciting developments in areas like eBPF-based networking, WebAssembly runtime support, and AI-driven autoscaling that will further solidify Kubernetes as the foundation of modern cloud infrastructure.</p>',
            'ai-ml-platform' => '<p>Building an AI/ML platform for enterprise use requires far more than just deploying models behind APIs. Our journey at NexusCore has taught us that the real challenges lie in model governance, data pipeline reliability, and ensuring consistent performance at scale.</p><p>Our NexusCore AI Engine now serves over 500 million inference requests daily across our customer base. The platform handles everything from data ingestion and feature engineering to model training, evaluation, and production deployment with built-in rollback capabilities.</p><p>One of the most valuable lessons we have learned is the importance of observability in ML systems. Model performance degradation can be subtle and slow, making it essential to implement comprehensive monitoring that tracks not just system metrics, but model-specific metrics like prediction distribution, feature drift, and latency percentiles.</p><p>We are currently working on integrating advanced capabilities like automated retraining triggers, A/B testing frameworks, and multi-model serving to help our customers get even more value from their AI investments.</p>',
            'zero-downtime' => '<p>Achieving zero-downtime deployments is no longer a luxury but a requirement for modern software organizations. Users expect continuous availability, and even brief outages can have significant business impact.</p><p>Blue-green deployments provide a straightforward approach: maintain two identical production environments and switch traffic between them. While simple to understand, this approach requires double the infrastructure and careful database migration strategies.</p><p>Canary deployments offer a more nuanced approach, gradually rolling out changes to a subset of users before full deployment. This allows teams to catch issues early with minimal blast radius, but requires sophisticated traffic management and monitoring.</p><p>At NexusCore, our deployment platform supports both strategies out of the box, with automated rollback triggers based on configurable health metrics. Our customers have achieved a 99.99% deployment success rate using these approaches.</p>',
            'cloud-security' => '<p>As organizations increasingly depend on cloud infrastructure, security must evolve from an afterthought to a foundational concern embedded in every architectural decision. The shared responsibility model means cloud providers handle physical security, but organizations remain responsible for their data, access controls, and application security.</p><p>Implementing a zero-trust security model is essential in cloud environments. Every request should be authenticated and authorized, regardless of whether it originates from inside or outside the network perimeter. This requires robust identity management, micro-segmentation, and continuous verification.</p><p>At NexusCore, our Shield platform provides automated compliance monitoring, vulnerability scanning, and threat detection across multi-cloud environments. Our customers report a 73% reduction in security incidents after implementing our recommended security practices.</p><p>Regular security audits, automated patch management, and comprehensive logging form the foundation of a strong cloud security posture that can adapt to evolving threats.</p>',
            'platform-engineering' => '<p>Platform engineering represents the next evolution in how development teams interact with infrastructure. Rather than requiring every developer to become a cloud infrastructure expert, platform engineering creates internal developer platforms that abstract complexity while maintaining flexibility.</p><p>A well-designed developer platform provides self-service capabilities for common tasks like provisioning databases, deploying services, and configuring monitoring. This dramatically reduces cognitive load on development teams and accelerates time-to-market for new features.</p><p>The key principles of effective platform engineering include treating your platform as a product, gathering feedback from internal users, and iterating continuously based on developer experience metrics.</p><p>NexusCore Cloud includes built-in platform engineering tools that help organizations create and manage their internal developer platforms, with features like service catalogs, environment provisioning, and integrated CI/CD pipelines.</p>',
            'iac-comparison' => '<p>Infrastructure as Code (IaC) has become an essential practice for modern cloud operations. Two of the most popular tools in this space, Terraform and Pulumi, take fundamentally different approaches to the same problem.</p><p>Terraform uses its own declarative HCL language, offering a consistent and well-understood syntax. Its state management and provider ecosystem make it a reliable choice for organizations that prefer configuration-as-code approaches.</p><p>Pulumi allows teams to use general-purpose programming languages like TypeScript, Python, and Go for infrastructure definition. This provides access to native language features like loops, conditions, and functions without learning a new language.</p><p>For enterprise environments, the choice often comes down to team skills and organizational culture. Teams with strong software engineering practices often prefer Pulumi\'s flexibility, while operations-focused teams may find Terraform\'s declarative approach more accessible.</p>',
            'observability' => '<p>In modern distributed systems, observability goes far beyond traditional monitoring. While monitoring tells you what is happening, observability helps you understand why. The three pillars — metrics, logs, and traces — each provide unique insights into system behavior.</p><p>Effective observability requires instrumentation at every level of the stack. From application code to infrastructure components, every system should emit structured data that can be correlated and analyzed to understand complex failure modes.</p><p>At NexusCore, we process over 50 terabytes of observability data daily across our platform. Our customers leverage this data to detect anomalies, diagnose performance issues, and optimize resource utilization across their entire infrastructure.</p><p>Implementing effective observability is an ongoing journey. Start with the golden signals — latency, traffic, errors, and saturation — and progressively add more detailed instrumentation as your system evolves.</p>',
            'cloud-migration' => '<p>Cloud migration is one of the most impactful initiatives an enterprise can undertake, but it requires careful planning and execution. Rushing into the cloud without a clear strategy often leads to increased costs, security vulnerabilities, and operational complexity.</p><p>The first step in any migration journey is a thorough assessment of existing workloads. Not everything belongs in the cloud, and some workloads may be better served by hybrid or on-premises solutions. A data-driven assessment helps organizations make informed decisions about what to migrate, when, and how.</p><p>The six Rs of cloud migration — Rehost, Replatform, Repurchase, Refactor, Retire, and Retain — provide a framework for categorizing workloads and determining the appropriate migration strategy for each.</p><p>At NexusCore, we have helped over 200 enterprises successfully migrate to the cloud, reducing their infrastructure costs by an average of 35% while improving performance and reliability. Our managed migration services handle everything from initial assessment to production cutover and post-migration optimization.</p>',
        ];

        return $contents[$topic] ?? '<p>Content coming soon.</p>';
    }
}
