@extends('layouts.app')

@section('content')
<x-hero
    badge="Platform Products"
    title="Built for <span class='gradient-text'>AI at Scale</span>"
    description="Purpose-built products that accelerate your AI development lifecycle, from experimentation to production."
    primary-text="Start Free Trial"
    primary-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                [
                    'name' => 'NexusCore Compute',
                    'tagline' => 'On-demand GPU clusters for training & inference',
                    'description' => 'Spin up GPU clusters in seconds. From single A100s to multi-node H100 supercomputers, fully managed and auto-scaling to match your workload demands.',
                    'pricing' => 'From $2.49/hr',
                    'badge' => 'Popular',
                    'features' => ['Auto-scaling GPU clusters', 'NVIDIA A100 & H100 support', 'Spot & reserved pricing', 'Real-time monitoring'],
                    'href' => route('products.show', 'nexuscore-compute'),
                ],
                [
                    'name' => 'NexusCore Serve',
                    'tagline' => 'Production model inference at scale',
                    'description' => 'Deploy ML models to production with automatic scaling, A/B testing, canary deployments, and sub-50ms global inference latency across 200+ edge locations.',
                    'pricing' => 'From $0.001/request',
                    'badge' => 'New',
                    'features' => ['Sub-50ms global latency', 'Automatic model scaling', 'A/B & canary deployments', 'Multi-framework support'],
                    'href' => route('products.show', 'nexuscore-serve'),
                ],
                [
                    'name' => 'NexusCore Pipelines',
                    'tagline' => 'End-to-end ML workflow orchestration',
                    'description' => 'Visual and code-based pipeline builder for data processing, training, evaluation, and deployment. Native integrations with popular ML frameworks.',
                    'pricing' => 'From $499/mo',
                    'badge' => null,
                    'features' => ['Visual & code-based builder', 'Built-in experiment tracking', 'Auto model versioning', 'Custom plugin SDK'],
                    'href' => route('products.show', 'nexuscore-pipelines'),
                ],
            ] as $product)
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-nexus overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                        <div class="relative w-20 h-20 rounded-2xl bg-nexus-cyan/10 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-10 h-10 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="font-display text-xl font-semibold text-nexus-navy-950">{{ $product['name'] }}</h3>
                            @if($product['badge'])
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan">{{ $product['badge'] }}</span>
                            @endif
                        </div>

                        <p class="text-nexus-cyan text-sm font-medium mb-2">{{ $product['tagline'] }}</p>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed mb-6">{{ $product['description'] }}</p>

                        <ul class="space-y-2 mb-6">
                            @foreach($product['features'] as $feature)
                                <li class="flex items-center gap-2 text-sm text-nexus-navy-600">
                                    <svg class="w-4 h-4 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M20 6L9 17l-5-5"/>
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <span class="font-display text-lg font-bold text-nexus-navy-950">{{ $product['pricing'] }}</span>
                            <a href="{{ $product['href'] }}" class="inline-flex items-center px-5 py-2.5 bg-nexus-cyan/10 text-nexus-cyan font-semibold text-sm rounded-lg hover:bg-nexus-cyan hover:text-nexus-navy-950 transition-all">
                                Learn More
                                <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Not Sure Which Product You Need?"
    description="Our solutions architects will help you build the perfect infrastructure stack for your AI workloads."
    button-text="Talk to an Expert"
    button-href="{{ route('contact.index') }}"
    secondary-text="Compare Plans"
    secondary-href="{{ route('pricing.index') }}"
/>
@endsection
