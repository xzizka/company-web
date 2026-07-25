@props([
    'title',
    'slug' => null,
    'excerpt',
    'category',
    'date',
    'readTime' => '5 min read',
    'image' => null,
    'author' => null,
    'href' => '#',
    'class' => '',
])

<a href="{{ $href }}" @class(['group block rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-nexus transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-nexus-cyan/30 dark:bg-nexus-navy-900/50 dark:border-nexus-navy-800 dark:hover:border-nexus-cyan/20', $class])>
    @if($image)
        <div class="aspect-[16/9] overflow-hidden">
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </div>
    @else
        <div class="aspect-[16/9] bg-gradient-to-br from-nexus-navy-950 via-nexus-navy-800 to-nexus-navy-950 flex items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-nexus-cyan/10 flex items-center justify-center">
                <svg class="w-8 h-8 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                </svg>
            </div>
        </div>
    @endif

    <div class="p-6">
        <div class="flex items-center gap-3 mb-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan">
                {{ $category }}
            </span>
            <span class="text-nexus-navy-400 dark:text-nexus-navy-500 text-xs">{{ $date }}</span>
            <span class="text-nexus-navy-400 dark:text-nexus-navy-500 text-xs">{{ $readTime }}</span>
        </div>

        <h3 class="font-display text-lg font-semibold text-nexus-navy-950 dark:text-white group-hover:text-nexus-cyan transition-colors mb-2 line-clamp-2">
            {{ $title }}
        </h3>

        <p class="text-nexus-navy-500 dark:text-nexus-navy-400 text-sm leading-relaxed line-clamp-3 mb-4">
            {{ $excerpt }}
        </p>

        @if($author)
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white text-[10px] font-bold">
                    {{ strtoupper(substr($author, 0, 1)) }}
                </div>
                <span class="text-xs text-nexus-navy-500 dark:text-nexus-navy-400">{{ $author }}</span>
            </div>
        @endif
    </div>
</a>
