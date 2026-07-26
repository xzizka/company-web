@props([
    'title' => 'Ready to Transform Your Infrastructure?',
    'description' => 'Join hundreds of companies already using NexusCore to power their AI workloads.',
    'buttonText' => 'Get Started Today',
    'buttonHref' => null,
    'secondaryText' => null,
    'secondaryHref' => null,
    'dark' => true,
    'class' => '',
])

<section @class([
    'relative py-20 lg:py-28 overflow-hidden',
    'bg-nexus-navy-950' => $dark,
    'bg-gradient-to-br from-nexus-cyan/5 to-nexus-orange/5' => !$dark,
    $class,
])>
    @if($dark)
        <div class="absolute inset-0 mesh-gradient opacity-50"></div>
        <div class="absolute inset-0 grid-bg"></div>
    @endif

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
            {{ $title }}
        </h2>

        @if($description)
            <p class="text-lg sm:text-xl text-nexus-navy-300 mb-10 max-w-2xl mx-auto">
                {{ $description }}
            </p>
        @endif

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ $buttonHref ?? route('contact.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/30 hover:shadow-xl hover:shadow-nexus-cyan/40 text-lg w-full sm:w-auto">
                {{ $buttonText }}
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            @if($secondaryText)
                <a href="{{ $secondaryHref ?? route('pricing.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-8 py-4 border-2 border-nexus-navy-600 text-white font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all text-lg w-full sm:w-auto">
                    {{ $secondaryText }}
                </a>
            @endif
        </div>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6 text-sm text-nexus-navy-400">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
                No credit card required
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
                14-day free trial
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
                Cancel anytime
            </div>
        </div>
    </div>
</section>
