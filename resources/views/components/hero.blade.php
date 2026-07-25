@props([
    'badge' => 'Trusted by 500+ Companies',
    'title' => 'Intelligent Infrastructure for the AI Era',
    'description' => 'Deploy, scale, and manage your AI workloads with confidence. NexusCore provides enterprise-grade cloud infrastructure purpose-built for machine learning.',
    'primaryText' => 'Start Building Free',
    'primaryHref' => '#',
    'secondaryText' => 'Book a Demo',
    'secondaryHref' => '#',
    'stats' => [],
    'class' => '',
])

<section @class(['relative pt-24 pb-16 lg:pt-32 lg:pb-24 overflow-hidden hero-gradient', $class]) aria-labelledby="hero-heading">
    <div class="absolute inset-0 mesh-gradient opacity-70" aria-hidden="true"></div>
    <div class="absolute inset-0 grid-bg" aria-hidden="true"></div>

    <div class="absolute top-20 left-10 w-72 h-72 bg-nexus-cyan/10 rounded-full blur-3xl animate-pulse" aria-hidden="true"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-nexus-orange/5 rounded-full blur-3xl animate-pulse" aria-hidden="true" style="animation-delay: 2s;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            @if($badge)
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-nexus-cyan/10 border border-nexus-cyan/20 text-nexus-cyan text-sm font-medium mb-8 animate-fade-in" role="status">
                    <span class="w-2 h-2 bg-nexus-cyan rounded-full animate-pulse" aria-hidden="true"></span>
                    {{ $badge }}
                </div>
            @endif

            <h1 id="hero-heading" class="font-display text-4xl sm:text-5xl lg:text-7xl font-bold text-white mb-6 animate-slide-up leading-tight">
                {!! $title !!}
            </h1>

            @if($description)
                <p class="text-lg sm:text-xl text-nexus-navy-300 max-w-3xl mx-auto mb-10 leading-relaxed animate-slide-up" style="animation-delay: 0.1s;">
                    {{ $description }}
                </p>
            @endif

            <div class="flex flex-wrap items-center justify-center gap-4 mb-16 animate-slide-up" style="animation-delay: 0.2s;">
                <a href="{{ $primaryHref }}" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all duration-300 shadow-lg shadow-nexus-cyan/30 hover:shadow-xl hover:shadow-nexus-cyan/40 hover:-translate-y-0.5 text-lg">
                    {{ $primaryText }}
                    <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>

                @if($secondaryText)
                    <a href="{{ $secondaryHref }}" class="inline-flex items-center px-8 py-4 border-2 border-nexus-navy-600 text-white font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all duration-300 hover:-translate-y-0.5 text-lg">
                        {{ $secondaryText }}
                    </a>
                @endif
            </div>
        </div>

        @if(count($stats) > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto animate-slide-up" style="animation-delay: 0.3s;" role="list" aria-label="Key statistics">
                @foreach($stats as $stat)
                    <div class="text-center" role="listitem">
                        <div class="font-display text-3xl lg:text-4xl font-bold text-white mb-1">{{ $stat['value'] }}</div>
                        <div class="text-nexus-navy-400 text-sm">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
