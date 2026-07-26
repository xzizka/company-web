@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-nexus-navy-950">
    <div class="absolute inset-0 mesh-gradient opacity-60"></div>
    <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-nexus-cyan/10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-nexus-orange/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 2s"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-nexus-cyan/10 border border-nexus-cyan/20 text-nexus-cyan text-sm font-medium mb-8 animate-fade-in-up" role="status">
            <span class="w-2 h-2 bg-nexus-cyan rounded-full animate-pulse"></span>
            Trusted by 500+ Companies Globally
        </div>

        <h1 class="font-display text-5xl sm:text-6xl lg:text-8xl font-bold text-white mb-6 animate-fade-in-up" style="animation-delay: 0.1s">
            Intelligent Infrastructure<br>
            for the <span class="gradient-text">AI Era</span>
        </h1>

        <p class="text-xl sm:text-2xl text-nexus-navy-300 max-w-3xl mx-auto mb-10 animate-fade-in-up" style="animation-delay: 0.2s">
            Deploy, scale, and manage your AI workloads with confidence. Enterprise-grade cloud infrastructure purpose-built for machine learning and artificial intelligence.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16 animate-fade-in-up" style="animation-delay: 0.3s">
            <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/30 hover:shadow-xl hover:shadow-nexus-cyan/40 text-lg">
                Start Building Free
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-4 border-2 border-nexus-navy-600 text-white font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all text-lg">
                Book a Demo
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto animate-fade-in-up" style="animation-delay: 0.4s" data-animate-stats>
            @foreach([
                ['value' => '99.99%', 'label' => 'Uptime SLA'],
                ['value' => '500+', 'label' => 'Enterprise Clients'],
                ['value' => '10M+', 'label' => 'API Calls Daily'],
                ['value' => '50+', 'label' => 'Countries Served'],
            ] as $stat)
                <div class="text-center">
                    <div class="text-3xl sm:text-4xl font-display font-bold text-white mb-1">{{ $stat['value'] }}</div>
                    <div class="text-sm text-nexus-navy-400">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-nexus-navy-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

{{-- Services Section --}}
<section class="py-20 lg:py-28 bg-white dark:bg-nexus-navy-950" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-4">Our Platform</span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 dark:text-white mb-4">Everything You Need to Scale AI</h2>
            <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 max-w-2xl mx-auto">From GPU clusters to model serving, we provide the complete infrastructure stack for artificial intelligence workloads.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'AI Compute Engine', 'description' => 'Access thousands of NVIDIA GPUs on-demand. Scale from a single A100 to massive H100 clusters in minutes.', 'icon' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/>', 'color' => 'cyan'],
                ['title' => 'Model Serving', 'description' => 'Deploy ML models with automatic scaling, A/B testing, and version management across multiple regions.', 'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>', 'color' => 'orange'],
                ['title' => 'Data Pipeline', 'description' => 'Build reliable data pipelines with real-time streaming, batch processing, and automated quality checks.', 'icon' => '<path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>', 'color' => 'cyan'],
                ['title' => 'Edge Computing', 'description' => 'Process data closer to your users with our global edge network spanning 200+ locations worldwide.', 'icon' => '<path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'color' => 'orange'],
                ['title' => 'Security Suite', 'description' => 'Enterprise-grade security with encryption, access controls, threat detection, and compliance monitoring.', 'icon' => '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>', 'color' => 'cyan'],
                ['title' => 'Monitoring & Observability', 'description' => 'Full-stack observability with metrics, logs, traces, and AI-powered anomaly detection across your infrastructure.', 'icon' => '<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>', 'color' => 'orange'],
            ] as $index => $service)
                <div class="group p-8 rounded-2xl bg-gray-50 dark:bg-nexus-navy-900 border border-gray-100 dark:border-nexus-navy-800 hover:border-nexus-cyan/30 dark:hover:border-nexus-cyan/30 transition-all duration-300 card-hover" data-animate style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="w-14 h-14 rounded-xl {{ $service['color'] === 'cyan' ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'bg-nexus-orange/10 text-nexus-orange' }} flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-3">{{ $service['title'] }}</h3>
                    <p class="text-nexus-navy-500 dark:text-nexus-navy-300 leading-relaxed">{{ $service['description'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('services.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-nexus-navy-200 dark:border-nexus-navy-700 text-nexus-navy-900 dark:text-white font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                View All Services
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- Products Section --}}
<section class="py-20 lg:py-28 bg-gray-50 dark:bg-nexus-navy-900" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-orange/10 text-nexus-orange text-sm font-semibold mb-4">Products</span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 dark:text-white mb-4">Platform Products</h2>
            <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 max-w-2xl mx-auto">Three powerful platforms designed to work together seamlessly.</p>
        </div>

        @if(isset($products) && count($products) > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <div class="bg-white dark:bg-nexus-navy-950 rounded-2xl p-8 border border-gray-100 dark:border-nexus-navy-800 card-hover" data-animate>
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-2">{{ $product->name }}</h3>
                        @if($product->tagline)
                            <p class="text-nexus-navy-500 dark:text-nexus-navy-300 mb-4">{{ $product->tagline }}</p>
                        @endif
                        @if($product->pricing_tier)
                            <span class="inline-block px-3 py-1 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-xs font-semibold mb-4">{{ ucfirst($product->pricing_tier) }}</span>
                        @endif
                        <a href="{{ route('products.show', $product->slug) }}" class="inline-flex items-center text-nexus-cyan font-semibold hover:underline">
                            Learn more
                            <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Testimonials --}}
@if(isset($testimonials) && count($testimonials) > 0)
<section class="py-20 lg:py-28 bg-white dark:bg-nexus-navy-950" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-4">Testimonials</span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 dark:text-white mb-4">Loved by Industry Leaders</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
                <x-testimonial-card
                    :name="$testimonial->name"
                    :position="$testimonial->position ?? ''"
                    :company="$testimonial->company ?? ''"
                    :content="$testimonial->content"
                    :rating="$testimonial->rating"
                    :avatar="$testimonial->avatar"
                />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Customers / Logos --}}
@if(isset($customers) && count($customers) > 0)
<section class="py-16 bg-gray-50 dark:bg-nexus-navy-900" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-sm font-semibold text-nexus-navy-400 uppercase tracking-wider mb-8">Trusted by leading companies worldwide</p>
        <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-12">
            @foreach($customers as $customer)
                <div class="text-nexus-navy-300 dark:text-nexus-navy-600 hover:text-nexus-navy-500 dark:hover:text-nexus-navy-400 transition-colors">
                    <span class="text-lg font-bold">{{ $customer->name }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="py-20 lg:py-28 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-40"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Transform Your AI Infrastructure?</h2>
        <p class="text-xl text-nexus-navy-300 mb-10">Join 500+ companies deploying AI workloads on NexusCore. Start for free, scale without limits.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/30 text-lg">
                Get Started Free
            </a>
            <a href="{{ route('pricing.index') }}" class="inline-flex items-center px-8 py-4 border-2 border-nexus-navy-600 text-white font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all text-lg">
                View Pricing
            </a>
        </div>
    </div>
</section>

{{-- Latest Blog Posts --}}
@if(isset($blogPosts) && count($blogPosts) > 0)
<section class="py-20 lg:py-28 bg-white dark:bg-nexus-navy-950" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-4">Blog</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white">Latest Insights</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex items-center text-nexus-cyan font-semibold hover:underline">
                View all posts
                <svg class="w-5 h-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($blogPosts as $post)
                <article class="group" data-animate>
                    <div class="aspect-video rounded-xl bg-gradient-to-br from-nexus-navy-200 to-nexus-navy-300 dark:from-nexus-navy-700 dark:to-nexus-navy-800 mb-4 overflow-hidden">
                        @if($post->featured_image)
                            <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-nexus-navy-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    @if($post->category)
                        <span class="inline-block px-3 py-1 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-xs font-semibold mb-3">{{ $post->category->name }}</span>
                    @endif
                    <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-2 group-hover:text-nexus-cyan transition-colors">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h3>
                    @if($post->excerpt)
                        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 text-sm line-clamp-2 mb-3">{{ $post->excerpt }}</p>
                    @endif
                    <div class="flex items-center gap-3 text-sm text-nexus-navy-400">
                        @if($post->author)
                            <span>{{ $post->author->name }}</span>
                            <span aria-hidden="true">&middot;</span>
                        @endif
                        <time datetime="{{ $post->published_at?->format('Y-m-d') }}">{{ $post->published_at?->format('M j, Y') }}</time>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
