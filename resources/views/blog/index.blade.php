@extends('layouts.app')

@section('content')
@php
    $categories = ['All', 'Engineering', 'Product', 'Research', 'Infrastructure', 'Company'];
@endphp

<x-hero
    badge="Blog"
    title="Insights & <span class='gradient-text'>Analysis</span>"
    description="Technical deep-dives, product updates, and industry analysis from the NexusCore engineering team."
    primary-text="Subscribe to Newsletter"
    primary-href="#newsletter"
/>

<section class="py-16 lg:py-24" x-data="{ activeCategory: 'All' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            @foreach($categories as $cat)
                <button @click="activeCategory = '{{ $cat }}'" :class="activeCategory === '{{ $cat }}' ? 'bg-nexus-cyan text-nexus-navy-950' : 'bg-white text-nexus-navy-600 border border-gray-200 hover:border-nexus-cyan/30'" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                [
                    'title' => 'How We Built Auto-Scaling GPU Clusters for 10,000+ Concurrent Jobs',
                    'excerpt' => 'A deep-dive into the architecture behind our auto-scaling GPU infrastructure that handles thousands of concurrent training jobs without manual intervention.',
                    'category' => 'Engineering',
                    'date' => 'Jan 15, 2025',
                    'readTime' => '8 min read',
                    'author' => 'Dr. James Murphy',
                    'href' => route('blog.show', 'auto-scaling-gpu-clusters'),
                ],
                [
                    'title' => 'Benchmarking H100 vs A100 for Large Language Model Training',
                    'excerpt' => 'We ran extensive benchmarks comparing NVIDIA H100 and A100 GPUs across different LLM training scenarios. Here are the results.',
                    'category' => 'Research',
                    'date' => 'Jan 8, 2025',
                    'readTime' => '12 min read',
                    'author' => 'Sarah Chen',
                    'href' => route('blog.show', 'h100-vs-a100-benchmarks'),
                ],
                [
                    'title' => 'Edge Inference: Serving Models in Under 50ms Globally',
                    'excerpt' => 'How our edge network distributes ML models across 200+ locations for real-time inference at the speed of light.',
                    'category' => 'Infrastructure',
                    'date' => 'Jan 2, 2025',
                    'readTime' => '6 min read',
                    'author' => 'Marcus Johnson',
                    'href' => route('blog.show', 'edge-inference-50ms'),
                ],
                [
                    'title' => 'Introducing NexusCore Pipelines 2.0',
                    'excerpt' => 'Our next-generation ML pipeline builder with visual workflow designer, code-based customization, and native framework integrations.',
                    'category' => 'Product',
                    'date' => 'Dec 28, 2024',
                    'readTime' => '5 min read',
                    'author' => 'Aoife Brennan',
                    'href' => route('blog.show', 'pipelines-2-launch'),
                ],
                [
                    'title' => 'Best Practices for Distributed Training on Multiple GPUs',
                    'excerpt' => 'Learn how to optimize your distributed training setup for maximum throughput and minimum cost with data parallelism and model parallelism strategies.',
                    'category' => 'Engineering',
                    'date' => 'Dec 20, 2024',
                    'readTime' => '10 min read',
                    'author' => 'Dr. Elena Kowalski',
                    'href' => route('blog.show', 'distributed-training-best-practices'),
                ],
                [
                    'title' => 'NexusCore Raises $45M Series B to Expand Edge Computing',
                    'excerpt' => 'We are excited to announce our $45M Series B funding round led by Sequoia Capital to expand our edge computing network and accelerate R&D.',
                    'category' => 'Company',
                    'date' => 'Dec 15, 2024',
                    'readTime' => '3 min read',
                    'author' => 'Aoife Brennan',
                    'href' => route('blog.show', 'series-b-funding'),
                ],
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

        <div class="mt-12 text-center">
            <nav class="inline-flex items-center gap-2">
                <span class="px-4 py-2 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-lg text-sm">1</span>
                <a href="#" class="px-4 py-2 text-nexus-navy-600 hover:bg-gray-100 rounded-lg text-sm font-medium transition-colors">2</a>
                <a href="#" class="px-4 py-2 text-nexus-navy-600 hover:bg-gray-100 rounded-lg text-sm font-medium transition-colors">3</a>
                <span class="text-nexus-navy-400">...</span>
                <a href="#" class="px-4 py-2 text-nexus-navy-600 hover:bg-gray-100 rounded-lg text-sm font-medium transition-colors">12</a>
                <a href="#" class="px-4 py-2 text-nexus-navy-600 hover:bg-gray-100 rounded-lg text-sm font-medium transition-colors">
                    Next
                    <svg class="w-4 h-4 ml-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </nav>
        </div>
    </div>
</section>

<section id="newsletter" class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-bold text-nexus-navy-950 mb-4">Never Miss a Post</h2>
        <p class="text-nexus-navy-600 text-lg mb-8">Subscribe to our newsletter for weekly technical insights and product updates.</p>
        <form class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto" action="{{ route('newsletter.subscribe') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-5 py-3.5 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all">
            <button type="submit" :disabled="submitting" class="px-8 py-3.5 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/20 disabled:opacity-50 whitespace-nowrap">
                <span x-show="!submitting">Subscribe</span>
                <span x-show="submitting" x-cloak>Subscribing...</span>
            </button>
        </form>
    </div>
</section>
@endsection
