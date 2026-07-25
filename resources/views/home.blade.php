@extends('layouts.app')

@section('content')
<x-hero
    badge="Trusted by 500+ Companies Globally"
    title="Intelligent Infrastructure for the <span class='gradient-text'>AI Era</span>"
    description="Deploy, scale, and manage your AI workloads with confidence. NexusCore provides enterprise-grade cloud infrastructure purpose-built for machine learning and artificial intelligence."
    primary-text="Start Building Free"
    primary-href="{{ route('contact.index') }}"
    secondary-text="Book a Demo"
    secondary-href="{{ route('contact.index') }}"
    :stats="[
        ['value' => '99.99%', 'label' => 'Uptime SLA'],
        ['value' => '50+', 'label' => 'Countries Served'],
        ['value' => '500+', 'label' => 'Enterprise Clients'],
        ['value'] => '10M+', 'label' => 'API Calls Daily'],
    ]"
/>

<section class="py-16 lg:py-24 bg-gray-50 dark:bg-nexus-navy-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Our Platform"
            title="Everything You Need to Scale AI"
            description="From GPU clusters to model serving, we provide the complete infrastructure stack for artificial intelligence workloads."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-16">
            @foreach([
                ['title' => 'AI Compute Engine', 'description' => 'Access thousands of NVIDIA GPUs on-demand. Scale from a single A100 to massive H100 clusters in minutes.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>'],
                ['title' => 'Cloud Platform', 'description' => 'Full-featured cloud environment with managed Kubernetes, databases, and networking built for AI.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 109 20h9a5 5 0 000-10z"/></svg>'],
                ['title' => 'ML Pipeline', 'description' => 'Automated machine learning pipelines from data ingestion through training to production deployment.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>'],
                ['title' => 'Edge Network', 'description' => 'Deploy AI models to 200+ edge locations worldwide for ultra-low latency inference at the edge.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>'],
                ['title' => 'Data Pipeline', 'description' => 'High-throughput data processing with real-time streaming, transformation, and feature engineering.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>'],
                ['title' => 'Security Suite', 'description' => 'Enterprise security with SOC2 compliance, encryption at rest and in transit, and RBAC controls.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'],
            ] as $feature)
                <x-card title="{{ $feature['title'] }}" description="{{ $feature['description'] }}" icon="{!! $feature['icon'] !!}" />
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Featured Products"
            title="Platform Products"
            description="Purpose-built tools that accelerate your AI development lifecycle."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
            @foreach([
                ['name' => 'NexusCore Compute', 'tagline' => 'On-demand GPU clusters', 'description' => 'Spin up GPU clusters in seconds. From single A100s to multi-node H100 supercomputers, managed and auto-scaling.', 'badge' => 'Popular', 'href' => route('products.index')],
                ['name' => 'NexusCore Serve', 'tagline' => 'Model inference at scale', 'description' => 'Deploy ML models to production with automatic scaling, A/B testing, and sub-50ms global inference latency.', 'badge' => 'New', 'href' => route('products.index')],
                ['name' => 'NexusCore Pipelines', 'tagline' => 'End-to-end ML workflows', 'description' => 'Visual and code-based pipeline builder for data processing, training, evaluation, and deployment workflows.', 'badge' => null, 'href' => route('products.index')],
            ] as $product)
                <a href="{{ $product['href'] }}" class="group block bg-white rounded-2xl border border-gray-100 shadow-nexus overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                        <div class="relative w-20 h-20 rounded-2xl bg-nexus-cyan/10 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-10 h-10 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors">{{ $product['name'] }}</h3>
                            @if($product['badge'])
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan">{{ $product['badge'] }}</span>
                            @endif
                        </div>
                        <p class="text-nexus-cyan text-sm font-medium mb-2">{{ $product['tagline'] }}</p>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $product['description'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-nexus-navy-200 text-nexus-navy-900 font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                View All Products
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50 dark:bg-nexus-navy-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Testimonials"
            title="Loved by Engineering Teams"
            description="See what developers and CTOs say about building on NexusCore."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
            @foreach([
                ['quote' => 'NexusCore cut our ML training time by 73%. The auto-scaling GPU clusters are genuinely revolutionary for our team.', 'author' => 'Sarah Chen', 'role' => 'Head of AI', 'company' => 'FinTech Corp', 'rating' => 5],
                ['quote' => 'We migrated from AWS SageMaker and saw a 40% cost reduction with better performance. The developer experience is unmatched.', 'author' => 'Marcus Johnson', 'role' => 'CTO', 'company' => 'DataVerse', 'rating' => 5],
                ['quote' => 'The edge inference network lets us serve models in under 50ms globally. That changed everything for our real-time product.', 'author' => 'Elena Kowalski', 'role' => 'VP Engineering', 'company' => 'EdgeAI Systems', 'rating' => 5],
            ] as $testimonial)
                <x-testimonial-card
                    quote="{{ $testimonial['quote'] }}"
                    author="{{ $testimonial['author'] }}"
                    role="{{ $testimonial['role'] }}"
                    company="{{ $testimonial['company'] }}"
                    rating="{{ $testimonial['rating'] }}"
                />
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Trusted Worldwide"
            title="Powering AI Innovation Across Industries"
            description="From startups to Fortune 500 companies, NexusCore delivers the infrastructure that powers the next generation of AI applications."
        />

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 mt-16 opacity-40">
            @foreach(['Stripe', 'Shopify', 'Notion', 'Vercel', 'Linear', 'Figma'] as $client)
                <div class="flex items-center justify-center h-12">
                    <span class="font-display text-xl font-bold text-nexus-navy-400 dark:text-nexus-navy-600">{{ $client }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 lg:py-28 bg-gradient-to-br from-nexus-cyan/5 to-nexus-orange/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-nexus-cyan/10 text-nexus-cyan border border-nexus-cyan/20 mb-6">Stay Updated</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 mb-4">Get the Latest AI Infrastructure Insights</h2>
                <p class="text-nexus-navy-600 text-lg leading-relaxed mb-8">Join 15,000+ engineers and CTOs who receive our weekly newsletter with technical deep-dives, product updates, and industry analysis.</p>

                <form class="flex flex-col sm:flex-row gap-3" action="{{ route('newsletter.subscribe') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-5 py-3.5 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all">
                    <button type="submit" :disabled="submitting" class="px-8 py-3.5 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/20 hover:shadow-xl hover:shadow-nexus-cyan/30 disabled:opacity-50 whitespace-nowrap">
                        <span x-show="!submitting">Subscribe Free</span>
                        <span x-show="submitting" x-cloak>Subscribing...</span>
                    </button>
                </form>
                <p class="text-nexus-navy-400 text-xs mt-3">No spam. Unsubscribe anytime. Read by teams at Google, Meta, and Amazon.</p>
            </div>

            <div class="hidden lg:block">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="bg-white rounded-2xl p-6 shadow-nexus border border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center mb-3" aria-hidden="true">
                                <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 text-sm mb-1">Technical Deep-Dives</h4>
                            <p class="text-nexus-navy-500 text-xs">Architecture decisions and performance optimizations</p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-nexus border border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-nexus-orange/10 flex items-center justify-center mb-3" aria-hidden="true">
                                <svg class="w-5 h-5 text-nexus-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 text-sm mb-1">Product Updates</h4>
                            <p class="text-nexus-navy-500 text-xs">New features and improvements before anyone else</p>
                        </div>
                    </div>
                    <div class="space-y-4 mt-8">
                        <div class="bg-white rounded-2xl p-6 shadow-nexus border border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center mb-3" aria-hidden="true">
                                <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 text-sm mb-1">Industry Analysis</h4>
                            <p class="text-nexus-navy-500 text-xs">Trends shaping the future of AI infrastructure</p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-nexus border border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-nexus-orange/10 flex items-center justify-center mb-3" aria-hidden="true">
                                <svg class="w-5 h-5 text-nexus-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 text-sm mb-1">Case Studies</h4>
                            <p class="text-nexus-navy-500 text-xs">How teams achieve results with NexusCore</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Blog"
            title="Latest from Our Engineers"
            description="Technical insights, product updates, and industry analysis from the NexusCore team."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
            @foreach([
                ['title' => 'How We Built Auto-Scaling GPU Clusters for 10,000+ Concurrent Jobs', 'excerpt' => 'A deep-dive into the architecture behind our auto-scaling GPU infrastructure that handles thousands of concurrent training jobs.', 'category' => 'Engineering', 'date' => 'Jan 15, 2025', 'readTime' => '8 min read', 'author' => 'Dr. James Murphy', 'href' => route('blog.show', 'auto-scaling-gpu-clusters')],
                ['title' => 'Benchmarking H100 vs A100 for Large Language Model Training', 'excerpt' => 'We ran extensive benchmarks comparing NVIDIA H100 and A100 GPUs across different LLM training scenarios.', 'category' => 'Research', 'date' => 'Jan 8, 2025', 'readTime' => '12 min read', 'author' => 'Sarah Chen', 'href' => route('blog.show', 'h100-vs-a100-benchmarks')],
                ['title' => 'Edge Inference: Serving Models in Under 50ms Globally', 'excerpt' => 'How our edge network distributes ML models across 200+ locations for real-time inference at the speed of light.', 'category' => 'Infrastructure', 'date' => 'Jan 2, 2025', 'readTime' => '6 min read', 'author' => 'Marcus Johnson', 'href' => route('blog.show', 'edge-inference-50ms')],
            ] as $post)
                <x-blog-card
                    title="{{ $post['title'] }}"
                    excerpt="{{ $post['excerpt'] }}"
                    category="{{ $post['category'] }}"
                    date="{{ $post['date'] }}"
                    read-time="{{ $post['readTime'] }}"
                    author="{{ $post['author'] }}"
                    href="{{ $post['href'] }}"
                />
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-nexus-navy-200 text-nexus-navy-900 font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                View All Posts
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50 dark:bg-nexus-navy-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Case Studies"
            title="Real Results from Real Teams"
            description="See how companies across industries leverage NexusCore to power their AI initiatives."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-16">
            @foreach([
                [
                    'title' => 'FinTech Corp Reduces ML Training Time by 73%',
                    'client' => 'FinTech Corp',
                    'industry' => 'Financial Services',
                    'excerpt' => 'How a leading fintech company leveraged NexusCore auto-scaling GPU clusters to dramatically reduce model training time and infrastructure costs.',
                    'results' => '73% faster training, 40% cost reduction',
                    'href' => route('case-studies.show', 'fintech-corp-training'),
                ],
                [
                    'title' => 'EdgeAI Systems Achieves Sub-50ms Global Inference',
                    'client' => 'EdgeAI Systems',
                    'industry' => 'Technology',
                    'excerpt' => 'EdgeAI deployed their computer vision models across NexusCore edge network, achieving ultra-low latency inference in 50+ countries.',
                    'results' => '50ms latency, 50+ countries',
                    'href' => route('case-studies.show', 'edgeai-global-inference'),
                ],
            ] as $case)
                <a href="{{ $case['href'] }}" class="group block bg-white rounded-2xl border border-gray-100 shadow-nexus overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                        <div class="relative text-center">
                            <span class="text-nexus-cyan text-sm font-semibold tracking-wide uppercase">{{ $case['industry'] }}</span>
                            <h3 class="font-display text-xl font-bold text-white mt-2">{{ $case['client'] }}</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-lg font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mb-2">{{ $case['title'] }}</h3>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed mb-4">{{ $case['excerpt'] }}</p>
                        <div class="flex items-center gap-2 text-nexus-cyan text-sm font-semibold">
                            {{ $case['results'] }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('case-studies.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-nexus-navy-200 text-nexus-navy-900 font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                View All Case Studies
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Scale Your AI Infrastructure?"
    description="Join 500+ companies already running their AI workloads on NexusCore. Start free, scale infinitely."
    button-text="Start Building Free"
    button-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>
@endsection
