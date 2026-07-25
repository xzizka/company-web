@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconRight' => false,
    'pill' => false,
    'class' => '',
])

@php
    $tag = $href ? 'a' : 'button';
    $hrefAttr = $href ? "href=\"{$href}\"" : '';
    $typeAttr = !$href ? "type=\"{$type}\"" : '';

    $baseClasses = 'inline-flex items-center justify-center font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';

    $sizeClasses = match($size) {
        'xs' => 'px-3 py-1.5 text-xs gap-1.5',
        'sm' => 'px-4 py-2 text-sm gap-2',
        'md' => 'px-6 py-3 text-sm gap-2',
        'lg' => 'px-8 py-3.5 text-base gap-2.5',
        'xl' => 'px-10 py-4 text-lg gap-3',
        default => 'px-6 py-3 text-sm gap-2',
    };

    $variantClasses = match($variant) {
        'primary' => 'bg-nexus-cyan text-nexus-navy-950 hover:bg-nexus-cyan-600 focus:ring-nexus-cyan shadow-md shadow-nexus-cyan/20 hover:shadow-lg hover:shadow-nexus-cyan/30',
        'secondary' => 'bg-nexus-navy-950 text-white hover:bg-nexus-navy-800 focus:ring-nexus-navy-500 dark:bg-nexus-cyan dark:text-nexus-navy-950 dark:hover:bg-nexus-cyan-600',
        'outline' => 'border-2 border-nexus-navy-200 text-nexus-navy-900 hover:border-nexus-cyan hover:text-nexus-cyan focus:ring-nexus-cyan dark:border-nexus-navy-600 dark:text-white dark:hover:border-nexus-cyan',
        'ghost' => 'text-nexus-navy-700 hover:text-nexus-cyan hover:bg-nexus-cyan/5 focus:ring-nexus-cyan dark:text-nexus-navy-200 dark:hover:text-nexus-cyan',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 shadow-md shadow-red-600/20',
        default => 'bg-nexus-cyan text-nexus-navy-950 hover:bg-nexus-cyan-600 focus:ring-nexus-cyan',
    };

    $roundedClass = $pill ? 'rounded-full' : 'rounded-lg';
@endphp

<{{ $tag }} {{ $hrefAttr }} {{ $typeAttr }} @class([
    $baseClasses,
    $sizeClasses,
    $variantClasses,
    $roundedClass,
    $class,
]) {{ $attributes }}>
    @if($icon && !$iconRight)
        {!! $icon !!}
    @endif
    {{ $slot }}
    @if($icon && $iconRight)
        {!! $icon !!}
    @endif
</{{ $tag }}>
