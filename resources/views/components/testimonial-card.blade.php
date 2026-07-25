@props([
    'name' => '',
    'position' => '',
    'company' => '',
    'content' => '',
    'rating' => 5,
    'avatar' => null,
])

<div class="bg-white dark:bg-nexus-navy-900 rounded-2xl p-8 shadow-lg shadow-nexus-navy-950/5 dark:shadow-black/20 border border-gray-100 dark:border-nexus-navy-800 card-hover" data-animate>
    <div class="flex items-center gap-1 mb-4">
        @for($i = 1; $i <= 5; $i++)
            <svg class="w-5 h-5 {{ $i <= $rating ? 'text-nexus-orange' : 'text-gray-200 dark:text-nexus-navy-700' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @endfor
    </div>

    <blockquote class="text-nexus-navy-600 dark:text-nexus-navy-200 leading-relaxed mb-6 text-lg">
        "{{ $content }}"
    </blockquote>

    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-full overflow-hidden bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
            @if($avatar)
                <img src="{{ $avatar }}" alt="{{ $name }}" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($name, 0, 1)) }}
            @endif
        </div>
        <div>
            <div class="font-semibold text-nexus-navy-900 dark:text-white">{{ $name }}</div>
            <div class="text-sm text-nexus-navy-500 dark:text-nexus-navy-400">{{ $position }}@if($company) at {{ $company }}@endif</div>
        </div>
    </div>
</div>
