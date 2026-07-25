@extends('layouts.app')

@section('content')
@php
    $study = $study ?? [
        'title' => 'FinTech Corp Reduces ML Training Time by 73%',
        'client' => 'FinTech Corp',
        'industry' => 'Financial Services',
        'challenge' => '<p>FinTech Corp, one of Europe\'s fastest-growing financial technology companies, was struggling with long ML model training times that were slowing their product development cycle. Their fraud detection models required training on billions of transactions, and their existing on-premise GPU cluster could only process one training job at a time, taking up to 72 hours per run.</p><p>The team needed to iterate quickly on model improvements to stay ahead of sophisticated fraud patterns, but the infrastructure bottleneck meant they could only run 2-3 training experiments per week. This was unacceptable in a market where fraud patterns evolve daily.</p>',
        'solution' => '<p>NexusCore worked closely with FinTech Corp\'s ML engineering team to design a custom auto-scaling GPU cluster configuration. The solution included:</p><ul><li>A dedicated pool of 128 NVIDIA H100 GPUs with automatic scaling based on workload demands</li><li>Custom data pipeline optimized for their transaction dataset format</li><li>Automated experiment tracking and model versioning through NexusCore Pipelines</li><li>Real-time monitoring dashboards for GPU utilization and training metrics</li></ul><p>The entire migration was completed in just two weeks, with NexusCore solutions architects providing hands-on support throughout the process.</p>',
        'results' => '<p>The results exceeded FinTech Corp\'s expectations across every metric:</p>',
        'metrics' => [
            ['value' => '73%', 'label' => 'Reduction in training time', 'description' => 'From 72 hours to under 20 hours per training run'],
            ['value' => '40%', 'label' => 'Infrastructure cost savings', 'description' => 'Annual infrastructure spend reduced by 40% through spot instances and auto-scaling'],
            ['value' => '3x', 'label' => 'Faster model iteration', 'description' => 'Team can now run 3x more experiments per week'],
            ['value' => '99.97%', 'label' => 'Platform uptime', 'description' => 'Zero training interruptions during the 6-month evaluation period'],
        ],
        'quote' => 'NexusCore transformed our ML operations. What used to take three days now takes less than 20 hours. Our fraud detection models are more accurate than ever, and our team can iterate at a pace that was previously impossible.',
        'quoteAuthor' => 'Sarah Chen',
        'quoteRole' => 'Head of AI, FinTech Corp',
    ];
@endphp

<x-hero
    badge="{{ $study['industry'] }}"
    title="{{ $study['title'] }}"
    description="How {{ $study['client'] }} achieved breakthrough results with NexusCore infrastructure."
    primary-text="Read More Case Studies"
    primary-href="{{ route('case-studies.index') }}"
    secondary-text="Start Your Story"
    secondary-href="{{ route('contact.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-16">
            <h2 class="font-display text-3xl font-bold text-nexus-navy-950 mb-6">The Challenge</h2>
            <div class="prose prose-lg max-w-none text-nexus-navy-600">{!! $study['challenge'] !!}</div>
        </div>

        <div class="mb-16">
            <h2 class="font-display text-3xl font-bold text-nexus-navy-950 mb-6">Our Solution</h2>
            <div class="prose prose-lg max-w-none text-nexus-navy-600">{!! $study['solution'] !!}</div>
        </div>

        <div class="mb-16">
            <h2 class="font-display text-3xl font-bold text-nexus-navy-950 mb-6">Results</h2>
            <div class="prose prose-lg max-w-none text-nexus-navy-600 mb-8">{!! $study['results'] !!}</div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($study['metrics'] as $metric)
                    <div class="text-center p-6 rounded-2xl bg-gray-50 border border-gray-100">
                        <div class="font-display text-3xl lg:text-4xl font-bold text-nexus-cyan mb-2">{{ $metric['value'] }}</div>
                        <div class="font-display font-semibold text-nexus-navy-950 text-sm mb-1">{{ $metric['label'] }}</div>
                        <div class="text-nexus-navy-500 text-xs">{{ $metric['description'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-nexus-navy-950 p-8 lg:p-12 relative overflow-hidden">
            <div class="absolute inset-0 mesh-gradient opacity-30"></div>
            <div class="relative">
                <svg class="w-10 h-10 text-nexus-cyan/50 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                </svg>
                <blockquote class="font-display text-xl lg:text-2xl text-white leading-relaxed mb-6">{{ $study['quote'] }}</blockquote>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr($study['quoteAuthor'], 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-semibold text-white">{{ $study['quoteAuthor'] }}</div>
                        <div class="text-nexus-navy-400 text-sm">{{ $study['quoteRole'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="More Case Studies"
            title="Related Success Stories"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            @foreach([
                ['title' => 'EdgeAI Achieves Sub-50ms Global Inference', 'client' => 'EdgeAI Systems', 'industry' => 'Technology', 'href' => route('case-studies.show', 'edgeai-global-inference')],
                ['title' => 'MedTech AI Scales to 1M+ Daily Diagnostics', 'client' => 'MedTech AI', 'industry' => 'Healthcare', 'href' => route('case-studies.show', 'medtech-diagnostic-scale')],
                ['title' => 'DataVerse Processes Petabyte-Scale Data', 'client' => 'DataVerse', 'industry' => 'Technology', 'href' => route('case-studies.show', 'dataverse-petabyte-processing')],
            ] as $related)
                <a href="{{ $related['href'] }}" class="group block bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <span class="text-nexus-cyan text-xs font-semibold tracking-wide uppercase">{{ $related['industry'] }}</span>
                    <h3 class="font-display text-lg font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mt-2 mb-1">{{ $related['title'] }}</h3>
                    <p class="text-nexus-navy-500 text-sm">{{ $related['client'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Write Your Success Story?"
    description="Let our solutions architects help you achieve similar results."
    button-text="Start Your Story"
    button-href="{{ route('contact.index') }}"
    secondary-text="View All Case Studies"
    secondary-href="{{ route('case-studies.index') }}"
/>
@endsection
