@extends('layouts.app')
@section('title', 'Search | NexusCore Technologies')
@section('content')
<section class="pt-32 pb-16 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold text-white mb-8">Search Results</h1>
        <form action="{{ route('search.index') }}" method="GET" class="relative" x-data="{ query: '{{ $query }}' }">
            <input
                type="text"
                name="q"
                x-model="query"
                value="{{ $query }}"
                placeholder="Search services, products, blog posts, careers..."
                class="w-full px-6 py-4 pr-14 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-nexus-navy-400 text-lg focus:outline-none focus:ring-2 focus:ring-nexus-cyan focus:border-transparent"
                autofocus
                aria-label="Search"
            >
            <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-nexus-cyan hover:text-white transition-colors" aria-label="Submit search">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
        </form>
    </div>
</section>

<section class="py-16 bg-white dark:bg-nexus-navy-950 min-h-[50vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($query && strlen($query) >= 2)
            <p class="text-nexus-navy-500 dark:text-nexus-navy-400 mb-8">
                Found <span class="font-semibold text-nexus-navy-900 dark:text-white">{{ $totalResults }}</span> results for "<span class="text-nexus-cyan">{{ $query }}</span>"
            </p>

            @if($results->count() > 0)
                <div class="space-y-4">
                    @foreach($results as $result)
                        <a href="{{ $result['url'] }}" class="block p-6 rounded-xl bg-gray-50 dark:bg-nexus-navy-900 border border-gray-100 dark:border-nexus-navy-800 hover:border-nexus-cyan/30 dark:hover:border-nexus-cyan/30 transition-all group">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 text-nexus-cyan flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs font-semibold text-nexus-cyan uppercase tracking-wider">{{ $result['type'] }}</span>
                                    <h3 class="text-lg font-semibold text-nexus-navy-900 dark:text-white group-hover:text-nexus-cyan transition-colors mt-1">{{ $result['title'] }}</h3>
                                    @if($result['description'])
                                        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 text-sm mt-1 line-clamp-2">{{ Str::limit(strip_tags($result['description']), 160) }}</p>
                                    @endif
                                </div>
                                <svg class="w-5 h-5 text-nexus-navy-300 group-hover:text-nexus-cyan transition-colors flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 text-nexus-navy-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-nexus-navy-600 dark:text-nexus-navy-300 mb-2">No results found</h3>
                    <p class="text-nexus-navy-400">Try different keywords or browse our site directly.</p>
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-nexus-navy-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-nexus-navy-600 dark:text-nexus-navy-300 mb-2">Enter a search term</h3>
                <p class="text-nexus-navy-400">Type at least 2 characters to search across our site.</p>
            </div>
        @endif
    </div>
</section>
@endsection
