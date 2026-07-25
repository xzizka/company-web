@extends('layouts.app')

@section('content')
<x-hero
    badge="Our Services"
    title="Enterprise <span class='gradient-text'>Cloud & AI Services</span>"
    description="End-to-end infrastructure services designed to accelerate your AI initiatives and reduce operational complexity."
    primary-text="Talk to an Expert"
    primary-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                [
                    'title' => 'AI Infrastructure Management',
                    'description' => 'Fully managed GPU and CPU infrastructure optimized for machine learning workloads. We handle provisioning, monitoring, and optimization so you can focus on building models.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>',
                    'href' => route('services.show', 'ai-infrastructure'),
                    'features' => ['Auto-scaling GPU clusters', '24/7 monitoring', 'Cost optimization'],
                ],
                [
                    'title' => 'Cloud Platform Services',
                    'description' => 'Enterprise cloud environment with managed Kubernetes, databases, object storage, and networking — all purpose-built for AI and ML workloads.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 109 20h9a5 5 0 000-10z"/></svg>',
                    'href' => route('services.show', 'cloud-platform'),
                    'features' => ['Managed Kubernetes', 'Auto-scaling databases', 'Global CDN'],
                ],
                [
                    'title' => 'ML Pipeline & MLOps',
                    'description' => 'Automated machine learning pipelines from data ingestion through training to production deployment. Built-in experiment tracking and model versioning.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                    'href' => route('services.show', 'ml-pipeline'),
                    'features' => ['Visual pipeline builder', 'Experiment tracking', 'Auto model versioning'],
                ],
                [
                    'title' => 'Edge Computing & Inference',
                    'description' => 'Deploy AI models to 200+ edge locations worldwide for ultra-low latency inference. Serve models closer to your users for real-time applications.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>',
                    'href' => route('services.show', 'edge-computing'),
                    'features' => ['200+ edge locations', 'Sub-50ms latency', 'Automatic failover'],
                ],
                [
                    'title' => 'Data Engineering & Pipeline',
                    'description' => 'High-throughput data processing with real-time streaming, transformation, and feature engineering. Ingest data from any source at any scale.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
                    'href' => route('services.show', 'data-engineering'),
                    'features' => ['Real-time streaming', 'Feature store', 'Data lake integration'],
                ],
                [
                    'title' => 'Security & Compliance',
                    'description' => 'Enterprise-grade security with SOC2 Type II compliance, encryption at rest and in transit, RBAC controls, and audit logging for every action.',
                    'icon' => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                    'href' => route('services.show', 'security-compliance'),
                    'features' => ['SOC2 Type II', 'End-to-end encryption', 'RBAC controls'],
                ],
            ] as $service)
                <a href="{{ $service['href'] }}" class="group block bg-white rounded-2xl border border-gray-100 shadow-nexus p-8 hover:shadow-xl hover:-translate-y-1 hover:border-nexus-cyan/30 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-nexus-cyan/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-nexus-cyan">{!! $service['icon'] !!}</span>
                    </div>

                    <h3 class="font-display text-xl font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mb-3">{{ $service['title'] }}</h3>
                    <p class="text-nexus-navy-500 text-sm leading-relaxed mb-6">{{ $service['description'] }}</p>

                    <ul class="space-y-2 mb-6">
                        @foreach($service['features'] as $feature)
                            <li class="flex items-center gap-2 text-sm text-nexus-navy-600">
                                <svg class="w-4 h-4 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M20 6L9 17l-5-5"/>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <span class="inline-flex items-center text-nexus-cyan font-semibold text-sm group-hover:gap-2 transition-all">
                        Learn More
                        <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Need a Custom Solution?"
    description="Our solutions architects can design a tailored infrastructure stack for your specific AI workloads."
    button-text="Schedule a Consultation"
    button-href="{{ route('contact.index') }}"
    secondary-text="View Case Studies"
    secondary-href="{{ route('case-studies.index') }}"
/>
@endsection
