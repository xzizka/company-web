@extends('layouts.app')
@section('title', 'Our Services | NexusCore Technologies')
@section('content')
<section class="pt-32 pb-16 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-6">Our Platform</span>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">Enterprise-Grade AI Infrastructure</h1>
        <p class="text-xl text-nexus-navy-300 max-w-3xl mx-auto">Everything you need to deploy, manage, and scale AI workloads in the cloud.</p>
    </div>
</section>

<section class="py-20 bg-white dark:bg-nexus-navy-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($services as $index => $service)
                <div class="group p-8 rounded-2xl bg-gray-50 dark:bg-nexus-navy-900 border border-gray-100 dark:border-nexus-navy-800 hover:border-nexus-cyan/30 dark:hover:border-nexus-cyan/30 transition-all duration-300 card-hover" data-animate>
                    <div class="w-14 h-14 rounded-xl {{ $index % 2 === 0 ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'bg-nexus-orange/10 text-nexus-orange' }} flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-3">{{ $service->name }}</h3>
                    @if($service->short_description)
                        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 leading-relaxed mb-4">{{ $service->short_description }}</p>
                    @endif
                    <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center text-nexus-cyan font-semibold hover:underline">
                        Learn more
                        <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('components.cta-section')
@include('components.newsletter')
@endsection
