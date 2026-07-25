@props([
    'title',
    'href' => null,
    'description' => null,
    'icon' => null,
    'image' => null,
    'badge' => null,
    'hover' => true,
    'class' => '',
    'bodyClass' => '',
    'dark' => false,
])

@php
    $tag = $href ? 'a' : 'div';
    $hrefAttr = $href ? "href=\"{$href}\"" : '';
@endphp

<{{ $tag }} {{ $hrefAttr }} @class([
    'group block rounded-2xl overflow-hidden transition-all duration-300',
    'bg-white border border-gray-100 shadow-nexus' => !$dark,
    'bg-nexus-navy-900/50 border border-nexus-navy-800 backdrop-blur-sm' => $dark,
    'hover:shadow-xl hover:shadow-nexus-cyan/10 hover:-translate-y-1 hover:border-nexus-cyan/30' => $hover && !$dark,
    'hover:shadow-xl hover:shadow-nexus-cyan/5 hover:-translate-y-1 hover:border-nexus-cyan/20' => $hover && $dark,
    $class,
]) x-data @if($href) x-init="$el.style.cursor = 'pointer'" @endif>
    @if($image)
        <div class="aspect-[16/10] overflow-hidden">
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </div>
    @endif

    <div @class(['p-6 lg:p-8', $bodyClass])>
        @if($badge)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan border border-nexus-cyan/20 mb-4">
                {{ $badge }}
            </span>
        @endif

        @if($icon)
            <div @class([
                'w-12 h-12 rounded-xl flex items-center justify-center mb-4',
                'bg-nexus-cyan/10 text-nexus-cyan' => !$dark,
                'bg-nexus-cyan/10 text-nexus-cyan' => $dark,
            ]) aria-hidden="true">
                {!! $icon !!}
            </div>
        @endif

        <h3 @class([
            'font-display text-xl font-semibold mb-2',
            'text-nexus-navy-950 group-hover:text-nexus-cyan' => !$dark,
            'text-white group-hover:text-nexus-cyan' => $dark,
        ])>
            {{ $title }}
        </h3>

        @if($description)
            <p @class([
                'text-sm leading-relaxed',
                'text-nexus-navy-600' => !$dark,
                'text-nexus-navy-300' => $dark,
            ])>
                {{ $description }}
            </p>
        @endif

        @if(isset($footer))
            <div class="mt-6 pt-4 border-t {{ $dark ? 'border-nexus-navy-800' : 'border-gray-100' }}">
                {{ $footer }}
            </div>
        @endif
    </div>
</{{ $tag }}>
