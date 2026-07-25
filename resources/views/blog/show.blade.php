@extends('layouts.app')

@section('content')
@php
    $post = $post ?? [
        'title' => 'How We Built Auto-Scaling GPU Clusters for 10,000+ Concurrent Jobs',
        'category' => 'Engineering',
        'date' => 'January 15, 2025',
        'readTime' => '8 min read',
        'author' => 'Dr. James Murphy',
        'authorRole' => 'CTO & Co-Founder',
        'authorBio' => 'PhD in Distributed Systems from Trinity College Dublin. Previously at Google Brain, where he worked on large-scale distributed training infrastructure.',
        'tags' => ['Infrastructure', 'GPU', 'Auto-Scaling', 'Distributed Systems'],
        'content' => '<p>At NexusCore, our auto-scaling GPU infrastructure handles over 10,000 concurrent training jobs daily. In this post, we share the architecture decisions and engineering trade-offs that made this possible.</p>

<h2>The Challenge</h2>
<p>When we started NexusCore, the cloud GPU market was dominated by manual provisioning. Users had to select their GPU type, configure networking, set up storage, and manage scaling themselves. This process could take hours or even days for large clusters.</p>
<p>We wanted to build a system that could automatically provision, scale, and optimize GPU clusters based on workload demands — all within seconds.</p>

<h2>Architecture Overview</h2>
<p>Our auto-scaling system is built on three core components:</p>

<h3>1. Workload Analyzer</h3>
<p>The workload analyzer continuously monitors incoming jobs, analyzing their resource requirements, priority levels, and expected durations. Using a custom scheduling algorithm, it predicts optimal GPU allocation strategies that maximize utilization while minimizing costs.</p>

<h3>2. Cluster Orchestrator</h3>
<p>The cluster orchestrator manages the lifecycle of GPU clusters, from provisioning to teardown. It interfaces with multiple cloud providers and our own bare-metal infrastructure to find the best available resources. Key innovations include:</p>
<ul><li>Pre-warmed GPU pools that reduce provisioning time to under 30 seconds</li><li>Intelligent placement algorithms that optimize for network topology</li><li>Automatic failover and health checking with sub-second detection</li></ul>

<h3>3. Cost Optimizer</h3>
<p>The cost optimizer dynamically balances workloads across spot, on-demand, and reserved instances. It uses predictive analytics to anticipate spot instance interruptions and gracefully migrate workloads before disruptions occur.</p>

<h2>Results</h2>
<p>Since launching our auto-scaling system, we have achieved:</p>
<ul><li>95%+ average GPU utilization across our fleet</li><li>Sub-30-second cluster provisioning for standard configurations</li><li>40% average cost reduction for our customers through intelligent scheduling</li><li>99.99% uptime across all auto-scaling operations</li></ul>

<h2>What is Next</h2>
<p>We are currently working on next-generation scheduling algorithms that incorporate reinforcement learning to further optimize cluster allocation. Early results show an additional 15% improvement in cost efficiency.</p>',
    ];
@endphp

<article class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <x-breadcrumb :items="[
                ['label' => 'Blog', 'href' => route('blog.index')],
                ['label' => $post['category']],
                ['label' => $post['title']],
            ]" />
        </div>

        <div class="mb-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan mb-4">{{ $post['category'] }}</span>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 mb-6 leading-tight">{{ $post['title'] }}</h1>

            <div class="flex flex-wrap items-center gap-6 text-sm text-nexus-navy-500">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white font-bold text-xs">
                        {{ strtoupper(substr($post['author'], 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-medium text-nexus-navy-950">{{ $post['author'] }}</div>
                        <div class="text-nexus-navy-400 text-xs">{{ $post['authorRole'] }}</div>
                    </div>
                </div>
                <span>{{ $post['date'] }}</span>
                <span>{{ $post['readTime'] }}</span>
            </div>
        </div>

        <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 rounded-2xl flex items-center justify-center mb-12 relative overflow-hidden">
            <div class="absolute inset-0 mesh-gradient opacity-30"></div>
            <div class="relative w-20 h-20 rounded-2xl bg-nexus-cyan/10 flex items-center justify-center">
                <svg class="w-10 h-10 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                </svg>
            </div>
        </div>

        <div class="prose prose-lg prose-nexus max-w-none mb-12">
            {!! $post['content'] !!}
        </div>

        <div class="flex flex-wrap gap-2 mb-12">
            @foreach($post['tags'] as $tag)
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-gray-100 text-nexus-navy-600 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors cursor-pointer">
                    {{ $tag }}
                </span>
            @endforeach
        </div>

        <div class="flex items-center justify-between py-6 border-t border-b border-gray-200 mb-12">
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-nexus-navy-500">Share:</span>
                <div class="flex gap-2">
                    <a href="#" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Share on LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Share on Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Share via Email">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-2xl p-8 mb-16">
            <div class="flex items-start gap-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white font-bold text-xl flex-shrink-0">
                    {{ strtoupper(substr($post['author'], 0, 2)) }}
                </div>
                <div>
                    <h4 class="font-display text-lg font-semibold text-nexus-navy-950 mb-1">{{ $post['author'] }}</h4>
                    <p class="text-nexus-cyan text-sm font-medium mb-2">{{ $post['authorRole'] }}</p>
                    <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $post['authorBio'] }}</p>
                </div>
            </div>
        </div>

        <div>
            <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-8">Related Posts</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Benchmarking H100 vs A100 for LLM Training', 'category' => 'Research', 'date' => 'Jan 8, 2025', 'href' => route('blog.show', 'h100-vs-a100-benchmarks')],
                    ['title' => 'Edge Inference: Sub-50ms Globally', 'category' => 'Infrastructure', 'date' => 'Jan 2, 2025', 'href' => route('blog.show', 'edge-inference-50ms')],
                    ['title' => 'Best Practices for Distributed Training', 'category' => 'Engineering', 'date' => 'Dec 20, 2024', 'href' => route('blog.show', 'distributed-training-best-practices')],
                ] as $related)
                    <a href="{{ $related['href'] }}" class="group block bg-white rounded-xl border border-gray-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <span class="text-nexus-cyan text-xs font-semibold">{{ $related['category'] }}</span>
                        <h4 class="font-display font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mt-2 mb-2">{{ $related['title'] }}</h4>
                        <span class="text-nexus-navy-400 text-xs">{{ $related['date'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</article>
@endsection
