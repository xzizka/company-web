@extends('layouts.app')

@section('content')
<x-hero
    badge="Careers"
    title="Join <span class='gradient-text'>Our Team</span>"
    description="Help us build the future of AI infrastructure. We are hiring exceptional people across engineering, product, and operations."
    primary-text="View Open Positions"
    primary-href="#positions"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Our Culture"
            title="Why NexusCore?"
            description="We are building something important, and we want extraordinary people to join us on this journey."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mt-16">
            @foreach([
                ['title' => 'Mission-Driven', 'description' => 'We are on a mission to democratize AI infrastructure. Every line of code you write impacts thousands of developers worldwide.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>'],
                ['title' => 'Technical Excellence', 'description' => 'Work with cutting-edge technology alongside world-class engineers from Google, Meta, AWS, and leading AI research labs.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>'],
                ['title' => 'Growth Mindset', 'description' => 'Generous learning budgets, conference sponsorships, and dedicated time for personal development and open-source contribution.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'],
                ['title' => 'Remote-Friendly', 'description' => 'Work from our Dublin headquarters or remotely across Europe. We believe great work happens when you have flexibility.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
            ] as $value)
                <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-nexus hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-center">
                    <div class="w-14 h-14 rounded-xl bg-nexus-cyan/10 flex items-center justify-center mx-auto mb-5">
                        <span class="text-nexus-cyan">{!! $value['icon'] !!}</span>
                    </div>
                    <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2">{{ $value['title'] }}</h3>
                    <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $value['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Benefits"
            title="Perks & Benefits"
            description="We take care of our team so they can focus on building great things."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-16">
            @foreach([
                ['title' => 'Competitive Salary', 'description' => 'Top-of-market compensation benchmarked against Dublin tech salaries, reviewed bi-annually.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
                ['title' => 'Equity Package', 'description' => 'Meaningful equity stakes so you share in the company\'s success. Four-year vesting with one-year cliff.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>'],
                ['title' => 'Health & Wellness', 'description' => 'Full private health insurance, dental, vision, and a wellness stipend of €1,200/year for gym, therapy, or wellness.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>'],
                ['title' => 'Learning Budget', 'description' => '€3,000 annual learning budget for conferences, courses, books, and certifications. Plus 5 dedicated learning days.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'],
                ['title' => 'Generous PTO', 'description' => '28 days paid time off plus public holidays, with a minimum 3-week consecutive break encouraged annually.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'],
                ['title' => 'Remote Setup', 'description' => '€2,000 home office stipend for equipment, ergonomic furniture, and a fast internet connection.', 'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>'],
            ] as $benefit)
                <div class="flex items-start gap-4 p-6 rounded-xl bg-white border border-gray-100 shadow-nexus">
                    <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0">
                        <span class="text-nexus-cyan">{!! $benefit['icon'] !!}</span>
                    </div>
                    <div>
                        <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">{{ $benefit['title'] }}</h4>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $benefit['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="positions" class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Open Positions"
            title="Find Your Role"
            description="We are looking for talented people to help us build the future of AI infrastructure."
        />

        <div class="mt-12 space-y-4">
            @foreach([
                ['title' => 'Senior Backend Engineer', 'department' => 'Engineering', 'location' => 'Dublin / Remote', 'type' => 'Full-time'],
                ['title' => 'ML Infrastructure Engineer', 'department' => 'Engineering', 'location' => 'Dublin / Remote', 'type' => 'Full-time'],
                ['title' => 'Frontend Engineer', 'department' => 'Engineering', 'location' => 'Dublin / Remote', 'type' => 'Full-time'],
                ['title' => 'Product Manager, Platform', 'department' => 'Product', 'location' => 'Dublin', 'type' => 'Full-time'],
                ['title' => 'Solutions Architect', 'department' => 'Customer Success', 'location' => 'Dublin / Remote', 'type' => 'Full-time'],
                ['title' => 'DevRel Engineer', 'department' => 'Marketing', 'location' => 'Remote (EU)', 'type' => 'Full-time'],
            ] as $job)
                <a href="{{ route('careers.show', Str::slug($job['title'])) }}" class="group flex flex-col sm:flex-row sm:items-center justify-between p-6 bg-white rounded-xl border border-gray-100 shadow-nexus hover:shadow-lg hover:-translate-y-0.5 hover:border-nexus-cyan/30 transition-all duration-300">
                    <div>
                        <h3 class="font-display text-lg font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors">{{ $job['title'] }}</h3>
                        <div class="flex flex-wrap items-center gap-3 mt-2 text-sm text-nexus-navy-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $job['department'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $job['location'] }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-4 sm:mt-0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan">{{ $job['type'] }}</span>
                        <svg class="w-5 h-5 text-nexus-navy-400 group-hover:text-nexus-cyan group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Don't See Your Role?"
    description="We are always looking for exceptional people. Send us your resume and tell us how you can contribute."
    button-text="Send Your Resume"
    button-href="{{ route('contact.index') }}"
    secondary-text="Learn About Us"
    secondary-href="{{ route('about') }}"
/>
@endsection
