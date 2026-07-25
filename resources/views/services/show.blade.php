@extends('layouts.app')

@section('content')
@php
    $service = $service ?? [
        'title' => 'AI Infrastructure Management',
        'slug' => 'ai-infrastructure',
        'description' => '<p>Our AI Infrastructure Management service provides fully managed GPU and CPU infrastructure optimized specifically for machine learning workloads. We handle every aspect of infrastructure operations — from provisioning and configuration to monitoring, optimization, and scaling — so your team can focus entirely on building and deploying models.</p><p>Built on our proprietary orchestration layer, we deliver automatic resource allocation, intelligent workload scheduling, and real-time performance monitoring across thousands of NVIDIA GPUs. Whether you need a single A100 for fine-tuning or a 1,024-GPU H100 cluster for large-scale training, our platform provisions and manages it in minutes.</p>',
        'features' => [
            'Auto-scaling GPU clusters from 1 to 1,024 nodes',
            'Support for NVIDIA A100, H100, and L40S GPUs',
            'Real-time resource monitoring and alerting',
            'Automatic failover and health checking',
            'Cost optimization with spot and reserved instances',
            '24/7 infrastructure support from Dublin NOC',
        ],
        'related_services' => ['Cloud Platform', 'ML Pipeline', 'Edge Computing'],
    ];
@endphp

<x-hero
    badge="Our Services"
    title="{{ $service['title'] }}"
    description="Enterprise-grade infrastructure managed by experts, optimized for performance and cost."
    primary-text="Get Started"
    primary-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="prose prose-lg max-w-none text-nexus-navy-600">
                {!! $service['description'] !!}
            </div>

            <div class="mt-16">
                <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-8">Key Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($service['features'] as $feature)
                        <div class="flex items-start gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M20 6L9 17l-5-5"/>
                                </svg>
                            </div>
                            <span class="text-nexus-navy-700 font-medium">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-16">
                <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-8">Related Services</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($service['related_services'] as $related)
                        <a href="{{ route('services.show', Str::slug($related)) }}" class="block p-6 rounded-xl border border-gray-200 hover:border-nexus-cyan/30 hover:shadow-lg transition-all duration-300 group text-center">
                            <h4 class="font-display font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors">{{ $related }}</h4>
                            <span class="inline-flex items-center text-nexus-cyan text-sm mt-2">
                                Learn More
                                <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Get Started?"
    description="Let our solutions architects design the perfect infrastructure for your AI workloads."
    button-text="Schedule a Consultation"
    button-href="{{ route('contact.index') }}"
    secondary-text="View All Services"
    secondary-href="{{ route('services.index') }}"
/>
@endsection
