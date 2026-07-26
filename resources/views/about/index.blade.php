@extends('layouts.app')
@section('title', 'About Us | NexusCore Technologies')
@section('content')
<section class="pt-32 pb-20 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">Building the Future of AI Infrastructure</h1>
            <p class="text-xl text-nexus-navy-300">We're a team of engineers, researchers, and entrepreneurs on a mission to make AI infrastructure accessible to every organization.</p>
        </div>
    </div>
</section>

{{-- Mission Section --}}
<section class="py-20 bg-white dark:bg-nexus-navy-950" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-4">Our Mission</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white mb-6">Democratizing AI Infrastructure</h2>
                <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 leading-relaxed mb-6">
                    Founded in 2024, NexusCore Technologies emerged from a simple observation: while AI models are becoming more powerful, the infrastructure to run them remains complex, expensive, and inaccessible to most organizations.
                </p>
                <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 leading-relaxed">
                    We're changing that by building intelligent, automated infrastructure that lets teams focus on what matters — building and deploying AI solutions that create real value.
                </p>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-3xl bg-gradient-to-br from-nexus-cyan/20 to-nexus-orange/20 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-7xl font-display font-bold gradient-text mb-2">500+</div>
                        <div class="text-nexus-navy-500 dark:text-nexus-navy-300 text-lg">Enterprise Clients</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Values Section --}}
<section class="py-20 bg-gray-50 dark:bg-nexus-navy-900" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white mb-4">Our Core Values</h2>
            <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 max-w-2xl mx-auto">The principles that guide every decision we make.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Engineering Excellence', 'description' => 'We obsess over every detail. From latency to reliability, we build infrastructure that exceeds expectations.', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                ['title' => 'Customer Obsession', 'description' => 'Your success is our success. We provide world-class support and continuously improve based on your feedback.', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['title' => 'Innovation at Scale', 'description' => 'We push boundaries while maintaining the stability and security that enterprise customers depend on.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ] as $value)
                <div class="p-8 rounded-2xl bg-white dark:bg-nexus-navy-950 border border-gray-100 dark:border-nexus-navy-800 card-hover" data-animate>
                    <div class="w-14 h-14 rounded-xl bg-nexus-cyan/10 text-nexus-cyan flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $value['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-3">{{ $value['title'] }}</h3>
                    <p class="text-nexus-navy-500 dark:text-nexus-navy-300 leading-relaxed">{{ $value['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team Section --}}
@if(isset($teamMembers) && count($teamMembers) > 0)
<section class="py-20 bg-white dark:bg-nexus-navy-950" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white mb-4">Leadership Team</h2>
            <p class="text-lg text-nexus-navy-500 dark:text-nexus-navy-300 max-w-2xl mx-auto">Meet the people building the future of AI infrastructure.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teamMembers as $member)
                <div class="text-center group" data-animate>
                    <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 bg-gradient-to-br from-nexus-cyan to-nexus-orange p-0.5">
                        @if($member->avatar)
                            <img src="{{ $member->avatar }}" alt="{{ $member->name }}" class="w-full h-full rounded-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full rounded-full bg-white dark:bg-nexus-navy-900 flex items-center justify-center">
                                <span class="text-3xl font-bold gradient-text">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <h3 class="font-display font-bold text-nexus-navy-950 dark:text-white group-hover:text-nexus-cyan transition-colors">{{ $member->name }}</h3>
                    @if($member->position)
                        <p class="text-sm text-nexus-navy-500 dark:text-nexus-navy-400">{{ $member->position }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('components.cta')
@endsection
