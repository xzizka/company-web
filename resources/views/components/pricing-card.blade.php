@props([
    'name',
    'price',
    'period' => '/month',
    'description' => null,
    'features' => [],
    'cta' => 'Get Started',
    'ctaHref' => '#',
    'highlighted' => false,
    'class' => '',
])

<div @class([
    'relative rounded-2xl p-6 sm:p-8 transition-all duration-300',
    'bg-white border-2 border-nexus-cyan shadow-glow dark:bg-nexus-navy-900/80 dark:border-nexus-cyan/50' => $highlighted,
    'bg-white border border-gray-200 shadow-nexus dark:bg-nexus-navy-900/50 dark:border-nexus-navy-800 hover:border-nexus-cyan/30' => !$highlighted,
    $class,
])>
    @if($highlighted)
        <div class="absolute -top-4 left-1/2 -translate-x-1/2">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-nexus-cyan to-nexus-orange text-white shadow-lg">
                Most Popular
            </span>
        </div>
    @endif

    <h3 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-2">{{ $name }}</h3>

    @if($description)
        <p class="text-nexus-navy-500 dark:text-nexus-navy-400 text-sm mb-6">{{ $description }}</p>
    @endif

    <div class="mb-8">
        <span class="font-display text-4xl font-bold text-nexus-navy-950 dark:text-white">${{ $price }}</span>
        <span class="text-nexus-navy-500 dark:text-nexus-navy-400 text-sm">{{ $period }}</span>
    </div>

    <ul class="space-y-3 mb-8">
        @foreach($features as $feature)
            <li class="flex items-start gap-3">
                <div class="w-5 h-5 rounded-full {{ $highlighted ? 'bg-nexus-cyan/20 text-nexus-cyan' : 'bg-nexus-navy-100 text-nexus-navy-600 dark:bg-nexus-navy-800 dark:text-nexus-cyan' }} flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <span class="text-nexus-navy-600 dark:text-nexus-navy-300 text-sm leading-snug">{{ $feature }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ $ctaHref }}" @class([
        'block w-full text-center min-h-[44px] py-3 px-6 rounded-xl font-semibold text-sm transition-all duration-200',
        'bg-nexus-cyan text-nexus-navy-950 hover:bg-nexus-cyan-600 shadow-md shadow-nexus-cyan/20' => $highlighted,
        'border-2 border-nexus-navy-200 text-nexus-navy-900 hover:border-nexus-cyan hover:text-nexus-cyan dark:border-nexus-navy-700 dark:text-white dark:hover:border-nexus-cyan' => !$highlighted,
    ])>
        {{ $cta }}
    </a>
</div>
