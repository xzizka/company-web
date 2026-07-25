@extends('layouts.app')

@section('content')
<x-hero
    badge="About NexusCore"
    title="Building the <span class='gradient-text'>Future of AI Infrastructure</span>"
    description="From Dublin to the world, NexusCore Technologies is on a mission to make AI infrastructure accessible, scalable, and intelligent."
    primary-text="Join Our Team"
    primary-href="{{ route('careers.index') }}"
    secondary-text="Contact Us"
    secondary-href="{{ route('contact.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <x-section-header
                    title="Our Mission"
                    description="We believe every company should have access to world-class AI infrastructure without the complexity of managing it themselves."
                />
                <p class="text-nexus-navy-600 leading-relaxed mb-6">Founded in 2022 in Dublin, Ireland, NexusCore Technologies was born from a simple observation: building and deploying AI models shouldn't require a dedicated infrastructure team.</p>
                <p class="text-nexus-navy-600 leading-relaxed mb-6">Our platform abstracts away the complexity of GPU management, distributed computing, and model serving, letting you focus on what matters - building great AI products.</p>
                <p class="text-nexus-navy-600 leading-relaxed">Today, we serve over 500 companies across 50+ countries, from ambitious startups to Fortune 500 enterprises, processing over 10 million API calls daily.</p>
            </div>
            <div class="grid grid-cols-2 gap-6">
                <x-stats-counter :value="500" suffix="+" label="Enterprise Clients" class="bg-white rounded-2xl p-8 shadow-nexus" />
                <x-stats-counter :value="99" suffix=".99%" label="Uptime SLA" class="bg-white rounded-2xl p-8 shadow-nexus" />
                <x-stats-counter :value="50" suffix="+" label="Countries Served" class="bg-white rounded-2xl p-8 shadow-nexus" />
                <x-stats-counter :value="120" suffix="+" label="Team Members" class="bg-white rounded-2xl p-8 shadow-nexus" />
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-nexus-navy-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            title="Our Values"
            description="The principles that guide everything we build."
            :dark="true"
        />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mt-16">
            @foreach([
                ['title' => 'Innovation', 'description' => 'We push the boundaries of what\'s possible in cloud infrastructure, investing heavily in R&D to deliver cutting-edge solutions.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>'],
                ['title' => 'Reliability', 'description' => 'We obsess over uptime because our customers depend on us. Our 99.99% SLA is a promise we never break.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>'],
                ['title' => 'Security', 'description' => 'Enterprise-grade security is built into every layer. SOC2 Type II certified, with encryption at rest and in transit.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>'],
                ['title' => 'Collaboration', 'description' => 'We build alongside our customers, listening to their needs and co-creating solutions that drive real business outcomes.', 'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'],
            ] as $value)
                <div class="text-center p-8 rounded-2xl bg-nexus-navy-900/50 border border-nexus-navy-800 group hover:border-nexus-cyan/30 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-nexus-cyan/10 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform">
                        <span class="text-nexus-cyan">{!! $value['icon'] !!}</span>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-white mb-3">{{ $value['title'] }}</h3>
                    <p class="text-nexus-navy-300 text-sm leading-relaxed">{{ $value['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Leadership"
            title="Meet Our Team"
            description="The experienced leaders driving NexusCore's mission to democratize AI infrastructure."
        />

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16">
            @foreach([
                ['name' => 'Aoife Brennan', 'role' => 'CEO & Co-Founder', 'bio' => 'Former VP of Engineering at AWS. 15+ years in cloud infrastructure.'],
                ['name' => 'Dr. James Murphy', 'role' => 'CTO & Co-Founder', 'bio' => 'PhD in Distributed Systems from Trinity College Dublin. Ex-Google Brain.'],
                ['name' => 'Sarah Chen', 'role' => 'VP of Engineering', 'bio' => 'Former Staff Engineer at Meta. Expert in large-scale ML systems.'],
                ['name' => 'Marcus Johnson', 'role' => 'VP of Product', 'bio' => 'Previously led product at Databricks. Passionate about developer tools.'],
                ['name' => 'Dr. Elena Kowalski', 'role' => 'Head of AI Research', 'bio' => 'Published 40+ papers on ML optimization. Former researcher at DeepMind.'],
                ['name' => 'Raj Patel', 'role' => 'CFO', 'bio' => 'Former finance director at Stripe. MBA from INSEAD.'],
                ['name' => 'Aoife O\'Sullivan', 'role' => 'VP of Sales', 'bio' => 'Built sales teams at Cloudflare and DigitalOcean. Enterprise specialist.'],
                ['name' => 'David Kim', 'role' => 'VP of Customer Success', 'bio' => 'Previously at Twilio. Expert in scaling customer operations globally.'],
            ] as $member)
                <x-team-card
                    name="{{ $member['name'] }}"
                    role="{{ $member['role'] }}"
                    bio="{{ $member['bio'] }}"
                />
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('careers.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-nexus-navy-200 text-nexus-navy-900 font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                Join Our Team
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50 dark:bg-nexus-navy-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Our Journey"
            title="Milestones"
            description="Key moments in our journey to build the world's best AI infrastructure platform."
        />

        <div class="mt-16 max-w-3xl mx-auto" x-data="{ active: 0 }">
            <div class="relative">
                <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-px bg-nexus-cyan/20"></div>

                @foreach([
                    ['year' => '2022', 'title' => 'Founded in Dublin', 'description' => 'NexusCore Technologies incorporated in Dublin, Ireland, with a seed round from enterprise angels.'],
                    ['year' => '2022', 'title' => 'Alpha Launch', 'description' => 'First GPU cluster management platform launched with 10 design-partner customers.'],
                    ['year' => '2023', 'title' => 'Series A - $12M', 'description' => 'Raised $12M Series A led by Sequoia Capital to expand infrastructure and team.'],
                    ['year' => '2023', 'title' => 'Global Expansion', 'description' => 'Expanded to 5 data center regions across Europe, North America, and Asia-Pacific.'],
                    ['year' => '2024', 'title' => '500 Enterprise Clients', 'description' => 'Reached 500 enterprise clients milestone, processing 10M+ API calls daily.'],
                    ['year' => '2024', 'title' => 'Series B - $45M', 'description' => 'Raised $45M Series B to accelerate R&D and expand edge computing network to 200+ locations.'],
                    ['year' => '2025', 'title' => 'NexusCore Platform 2.0', 'description' => 'Launched next-generation platform with auto-scaling H100 clusters and real-time ML pipelines.'],
                ] as $index => $milestone)
                    <div class="relative flex items-start gap-8 mb-12 {{ $index % 2 === 0 ? 'md:flex-row' : 'md:flex-row-reverse' }}" x-intersect.once="active >= {{ $index }}">
                        <div class="hidden md:block md:w-1/2 {{ $index % 2 === 0 ? 'text-right pr-12' : 'text-left pl-12' }}">
                            <div class="inline-block px-3 py-1 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-bold mb-2">{{ $milestone['year'] }}</div>
                            <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2">{{ $milestone['title'] }}</h3>
                            <p class="text-nexus-navy-500 text-sm">{{ $milestone['description'] }}</p>
                        </div>

                        <div class="absolute left-4 md:left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-white border-2 border-nexus-cyan flex items-center justify-center z-10">
                            <div class="w-3 h-3 rounded-full bg-nexus-cyan"></div>
                        </div>

                        <div class="md:hidden pl-12">
                            <div class="inline-block px-3 py-1 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-bold mb-2">{{ $milestone['year'] }}</div>
                            <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2">{{ $milestone['title'] }}</h3>
                            <p class="text-nexus-navy-500 text-sm">{{ $milestone['description'] }}</p>
                        </div>

                        <div class="hidden md:block md:w-1/2"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Trusted Worldwide"
            title="Our Customers"
            description="From startups to Fortune 500 companies, teams trust NexusCore to power their AI infrastructure."
        />

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 mt-16 opacity-40">
            @foreach(['Stripe', 'Shopify', 'Notion', 'Vercel', 'Linear', 'Figma', 'Plaid', 'Revolut', 'Wise', 'Intercom', 'Typeform', 'SumUp'] as $client)
                <div class="flex items-center justify-center h-12">
                    <span class="font-display text-lg font-bold text-nexus-navy-400 dark:text-nexus-navy-600">{{ $client }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Want to Be Part of This?"
    description="We're always looking for exceptional people to join our mission."
    button-text="View Open Positions"
    button-href="{{ route('careers.index') }}"
    secondary-text="Learn More About Us"
    secondary-href="{{ route('about') }}"
/>
@endsection
