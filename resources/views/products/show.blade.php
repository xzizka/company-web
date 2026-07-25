@extends('layouts.app')

@section('content')
@php
    $product = $product ?? [
        'name' => 'NexusCore Compute',
        'tagline' => 'On-demand GPU clusters for training & inference',
        'description' => '<p>NexusCore Compute provides instant access to thousands of NVIDIA GPUs through a fully managed platform. Whether you are fine-tuning a language model on a single GPU or training a foundation model across thousands of H100s, our platform scales automatically to meet your needs.</p><p>Built on a custom orchestration layer that optimizes GPU utilization to over 95%, we deliver unmatched performance at competitive prices. Our intelligent scheduler dynamically allocates resources, balances workloads, and optimizes for both performance and cost.</p>',
        'pricing_tier' => 'Usage-based',
        'pricing_info' => 'From $2.49/hr per GPU (A100) | From $4.99/hr per GPU (H100)',
        'features' => [
            ['title' => 'Auto-Scaling Clusters', 'description' => 'Automatically scale from 1 to 1,024 GPUs based on workload demand. No manual intervention required.'],
            ['title' => 'Multiple GPU Types', 'description' => 'Choose from NVIDIA A100 (40GB/80GB), H100 (80GB), and L40S GPUs to match your workload requirements.'],
            ['title' => 'Spot & Reserved Pricing', 'description' => 'Save up to 70% with spot instances for fault-tolerant workloads, or lock in rates with reserved capacity.'],
            ['title' => 'Real-Time Monitoring', 'description' => 'Monitor GPU utilization, memory, temperature, and network throughput in real-time with customizable dashboards.'],
            ['title' => 'Network Optimization', 'description' => 'InfiniBand interconnects between nodes deliver up to 400 Gbps for distributed training workloads.'],
            ['title' => 'Security & Compliance', 'description' => 'SOC2 Type II certified. Dedicated VPCs, encrypted storage, and RBAC controls included by default.'],
        ],
    ];
@endphp

<x-hero
    badge="NexusCore Compute"
    title="{{ $product['name'] }}"
    description="{{ $product['tagline'] }}"
    primary-text="Start Free Trial"
    primary-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="prose prose-lg max-w-none text-nexus-navy-600">
                {!! $product['description'] !!}
            </div>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($product['features'] as $feature)
                    <div class="flex items-start gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100 hover:border-nexus-cyan/30 transition-colors">
                        <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">{{ $feature['title'] }}</h4>
                            <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $feature['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 rounded-2xl bg-nexus-navy-950 p-8 lg:p-12 relative overflow-hidden">
                <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                <div class="relative text-center">
                    <h3 class="font-display text-2xl font-bold text-white mb-3">Screenshot / Demo Area</h3>
                    <p class="text-nexus-navy-300 mb-6">Interactive demo and product screenshots coming soon.</p>
                    <div class="aspect-[16/9] bg-nexus-navy-900/50 rounded-xl border border-nexus-navy-800 flex items-center justify-center">
                        <svg class="w-16 h-16 text-nexus-navy-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center">
                <div class="inline-flex items-center gap-3 px-6 py-3 rounded-xl bg-nexus-cyan/10 border border-nexus-cyan/20">
                    <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-display font-semibold text-nexus-navy-950">{{ $product['pricing_tier'] }} — {{ $product['pricing_info'] }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Accelerate Your AI Workloads?"
    description="Start with a free trial. No credit card required."
    button-text="Start Free Trial"
    button-href="{{ route('contact.index') }}"
    secondary-text="Talk to Sales"
    secondary-href="{{ route('contact.index') }}"
/>
@endsection
