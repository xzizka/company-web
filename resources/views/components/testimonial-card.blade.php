@props([
    'title',
    'quote',
    'author',
    'role' => null,
    'company' => null,
    'avatar' => null,
    'rating' => 5,
    'class' => '',
])

<div @class(['bg-white rounded-2xl p-8 shadow-nexus border border-gray-100 dark:bg-nexus-navy-900/50 dark:border-nexus-navy-800', $class]) x-data>
    @if($rating)
        <div class="flex gap-1 mb-4">
            @for($i = 0; $i < $rating; $i++)
                <svg class="w-5 h-5 text-nexus-orange" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
        </div>
    @endif

    @if($quote)
        <blockquote class="text-nexus-navy-700 dark:text-nexus-navy-200 text-sm leading-relaxed mb-6 italic">
            "{{ $quote }}"
        </blockquote>
    @endif

    @if(isset($slot) && !$quote)
        <div class="mb-6 text-nexus-navy-700 dark:text-nexus-navy-200 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    @endif

    <div class="flex items-center gap-4">
        @if($avatar)
            <img src="{{ $avatar }}" alt="{{ $author }}" class="w-12 h-12 rounded-full object-cover">
        @else
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr($author, 0, 2)) }}
            </div>
        @endif
        <div>
            <div class="font-semibold text-nexus-navy-950 dark:text-white text-sm">{{ $author }}</div>
            @if($role || $company)
                <div class="text-nexus-navy-500 dark:text-nexus-navy-400 text-xs">
                    {{ $role }}@if($role && $company) at @endif{{ $company }}
                </div>
            @endif
        </div>
    </div>
</div>
