@props([
    'title',
    'subtitle' => null,
    'description' => null,
    'badge' => null,
    'centered' => true,
    'dark' => false,
    'class' => '',
])

<section @class([
    'py-16 lg:py-24',
    'bg-nexus-navy-950 text-white' => $dark,
    $class,
])>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div @class([
            'max-w-3xl',
            'mx-auto text-center' => $centered,
        ])>
            @if($badge)
                <span @class([
                    'inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase mb-6',
                    'bg-nexus-cyan/10 text-nexus-cyan border border-nexus-cyan/20' => !$dark,
                    'bg-nexus-cyan/20 text-nexus-cyan border border-nexus-cyan/30' => $dark,
                ])>
                    {{ $badge }}
                </span>
            @endif

            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight mb-4">
                {{ $title }}
            </h2>

            @if($subtitle)
                <p @class([
                    'text-lg sm:text-xl font-medium mb-4',
                    'text-nexus-cyan' => !$dark,
                    'text-nexus-cyan' => $dark,
                ])>
                    {{ $subtitle }}
                </p>
            @endif

            @if($description)
                <p @class([
                    'text-lg leading-relaxed',
                    'text-nexus-navy-600' => !$dark,
                    'text-nexus-navy-300' => $dark,
                ])>
                    {{ $description }}
                </p>
            @endif

            @if(isset($actions))
                <div class="mt-8 flex flex-wrap gap-4 {{ $centered ? 'justify-center' : '' }}">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</section>
