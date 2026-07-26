@extends('layouts.app')
@section('title', 'Blog | NexusCore Technologies')
@section('content')
<section class="pt-32 pb-16 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4">Blog & Insights</h1>
            <p class="text-xl text-nexus-navy-300">Technical deep-dives, product updates, and industry analysis from our engineering team.</p>
        </div>
    </div>
</section>

<section class="py-16 bg-white dark:bg-nexus-navy-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Categories Filter --}}
        <div class="flex flex-wrap items-center gap-3 mb-12">
            <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !request('category') ? 'bg-nexus-cyan text-nexus-navy-950' : 'bg-gray-100 dark:bg-nexus-navy-800 text-nexus-navy-600 dark:text-nexus-navy-300 hover:bg-gray-200 dark:hover:bg-nexus-navy-700' }}">
                All Posts
            </a>
            @foreach($categories as $category)
                <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('category') === $category->slug ? 'bg-nexus-cyan text-nexus-navy-950' : 'bg-gray-100 dark:bg-nexus-navy-800 text-nexus-navy-600 dark:text-nexus-navy-300 hover:bg-gray-200 dark:hover:bg-nexus-navy-700' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Posts Grid --}}
        @if(count($posts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article class="group" data-animate>
                        <div class="aspect-video rounded-xl bg-gradient-to-br from-nexus-navy-200 to-nexus-navy-300 dark:from-nexus-navy-700 dark:to-nexus-navy-800 mb-4 overflow-hidden">
                            @if($post->featured_image)
                                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-nexus-navy-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        @if($post->category)
                            <span class="inline-block px-3 py-1 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-xs font-semibold mb-3">{{ $post->category->name }}</span>
                        @endif
                        <h2 class="font-display text-xl font-bold text-nexus-navy-950 dark:text-white mb-2 group-hover:text-nexus-cyan transition-colors">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        @if($post->excerpt)
                            <p class="text-nexus-navy-500 dark:text-nexus-navy-300 text-sm line-clamp-2 mb-3">{{ $post->excerpt }}</p>
                        @endif
                        <div class="flex items-center gap-3 text-sm text-nexus-navy-400">
                            @if($post->author)
                                <span>{{ $post->author->name }}</span>
                                <span aria-hidden="true">&middot;</span>
                            @endif
                            <time datetime="{{ $post->published_at?->format('Y-m-d') }}">{{ $post->published_at?->format('M j, Y') }}</time>
                            @if($post->reading_time)
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $post->reading_time }} min read</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-nexus-navy-400 text-lg">No blog posts found.</p>
            </div>
        @endif
    </div>
</section>
@endsection
