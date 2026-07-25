@extends('layouts.app')

@section('content')
<x-hero
    badge="Case Studies"
    title="Success <span class='gradient-text'>Stories</span>"
    description="See how companies across industries leverage NexusCore to power their AI initiatives and achieve remarkable results."
    primary-text="Start Your Story"
    primary-href="{{ route('contact.index') }}"
/>

<section class="py-16 lg:py-24" x-data="{ industry: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            @foreach(['all' => 'All Industries', 'fintech' => 'Financial Services', 'healthcare' => 'Healthcare', 'technology' => 'Technology', 'retail' => 'Retail & E-Commerce', 'manufacturing' => 'Manufacturing'] as $key => $label)
                <button @click="industry = '{{ $key }}'" :class="industry === '{{ $key }}' ? 'bg-nexus-cyan text-nexus-navy-950' : 'bg-white text-nexus-navy-600 border border-gray-200 hover:border-nexus-cyan/30'" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                [
                    'title' => 'FinTech Corp Reduces ML Training Time by 73%',
                    'client' => 'FinTech Corp',
                    'industry' => 'fintech',
                    'industryLabel' => 'Financial Services',
                    'excerpt' => 'How a leading European fintech company leveraged NexusCore auto-scaling GPU clusters to dramatically reduce model training time and infrastructure costs.',
                    'metrics' => ['73% faster training', '40% cost reduction', '3x model iteration speed'],
                    'href' => route('case-studies.show', 'fintech-corp-training'),
                ],
                [
                    'title' => 'EdgeAI Achieves Sub-50ms Global Inference',
                    'client' => 'EdgeAI Systems',
                    'industry' => 'technology',
                    'industryLabel' => 'Technology',
                    'excerpt' => 'EdgeAI deployed their computer vision models across the NexusCore edge network, achieving ultra-low latency inference in 50+ countries worldwide.',
                    'metrics' => ['<50ms latency', '50+ countries', '99.99% uptime'],
                    'href' => route('case-studies.show', 'edgeai-global-inference'),
                ],
                [
                    'title' => 'MedTech AI Scales Diagnostic Models to 1M+ Daily',
                    'client' => 'MedTech AI',
                    'industry' => 'healthcare',
                    'industryLabel' => 'Healthcare',
                    'excerpt' => 'MedTech AI scaled their medical imaging diagnostic platform to serve over 1 million scans daily using NexusCore managed GPU infrastructure.',
                    'metrics' => ['1M+ scans/day', '98.5% accuracy', '60% infrastructure savings'],
                    'href' => route('case-studies.show', 'medtech-diagnostic-scale'),
                ],
                [
                    'title' => 'RetailCo Personalizes Recommendations in Real-Time',
                    'client' => 'RetailCo',
                    'industry' => 'retail',
                    'industryLabel' => 'Retail & E-Commerce',
                    'excerpt' => 'RetailCo deployed real-time recommendation engines on NexusCore, delivering personalized product suggestions to 50M+ daily active users.',
                    'metrics' => ['50M+ daily users', '23% revenue increase', '<10ms inference'],
                    'href' => route('case-studies.show', 'retailco-recommendations'),
                ],
                [
                    'title' => 'AutoDrive Trains Autonomous Vehicle Models 5x Faster',
                    'client' => 'AutoDrive',
                    'industry' => 'manufacturing',
                    'industryLabel' => 'Manufacturing',
                    'excerpt' => 'AutoDrive accelerated their autonomous vehicle perception model training from weeks to days using NexusCore H100 GPU clusters.',
                    'metrics' => ['5x faster training', '$2M annual savings', '1,024 GPU cluster'],
                    'href' => route('case-studies.show', 'autodrive-av-training'),
                ],
                [
                    'title' => 'DataVerse Processes Petabyte-Scale Datasets',
                    'client' => 'DataVerse',
                    'industry' => 'technology',
                    'industryLabel' => 'Technology',
                    'excerpt' => 'DataVerse leveraged NexusCore data pipeline and compute services to process and analyze petabyte-scale datasets for their AI analytics platform.',
                    'metrics' => ['10x faster processing', '90% cost reduction', 'Petabyte-scale'],
                    'href' => route('case-studies.show', 'dataverse-petabyte-processing'),
                ],
            ] as $case)
                <a href="{{ $case['href'] }}" x-show="industry === 'all' || industry === '{{ $case['industry'] }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="group block bg-white rounded-2xl border border-gray-100 shadow-nexus overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                        <div class="relative text-center">
                            <span class="text-nexus-cyan text-xs font-semibold tracking-wide uppercase">{{ $case['industryLabel'] }}</span>
                            <h3 class="font-display text-lg font-bold text-white mt-2">{{ $case['client'] }}</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-lg font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mb-2">{{ $case['title'] }}</h3>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed mb-4">{{ $case['excerpt'] }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($case['metrics'] as $metric)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-nexus-cyan/10 text-nexus-cyan">{{ $metric }}</span>
                            @endforeach
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Write Your Success Story?"
    description="Join hundreds of companies achieving remarkable results with NexusCore infrastructure."
    button-text="Get Started Today"
    button-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>
@endsection
