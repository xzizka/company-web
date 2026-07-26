@extends('layouts.app')
@section('title', $post->meta_title ?: $post->title . ' | NexusCore Technologies')
@section('content')
<section class="pt-32 pb-16 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center text-nexus-navy-400 hover:text-nexus-cyan transition-colors mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Blog
        </a>
        @if($post->category)
            <span class="inline-block px-4 py-1.5 rounded-full bg-nexus-cyan/10 text-nexus-cyan text-sm font-semibold mb-4">{{ $post->category->name }}</span>
        @endif
        <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">{{ $post->title }}</h1>
        <div class="flex items-center gap-4 text-nexus-navy-300">
            @if($post->author)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-nexus-cyan to-nexus-orange flex items-center justify-center text-white text-sm font-bold">
                        {{ strtoupper(substr($post->author->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium text-white">{{ $post->author->name }}</div>
                        <div class="text-sm">{{ $post->author->role ?? 'Author' }}</div>
                    </div>
                </div>
            @endif
            <span aria-hidden="true">&middot;</span>
            <time datetime="{{ $post->published_at?->format('Y-m-d') }}">{{ $post->published_at?->format('F j, Y') }}</time>
            @if($post->reading_time)
                <span aria-hidden="true">&middot;</span>
                <span>{{ $post->reading_time }} min read</span>
            @endif
        </div>
    </div>
</section>

<article class="py-16 bg-white dark:bg-nexus-navy-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($post->featured_image)
            <div class="aspect-video rounded-2xl overflow-hidden mb-10">
                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="prose prose-lg dark:prose-invert max-w-none">
            {!! $post->content !!}
        </div>

        @if($post->tags->count())
            <div class="mt-10 pt-8 border-t border-gray-200 dark:border-nexus-navy-800">
                <div class="flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                        <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-nexus-navy-800 text-nexus-navy-600 dark:text-nexus-navy-300 text-sm">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Related Posts --}}
        @if(isset($relatedPosts) && count($relatedPosts) > 0)
            <div class="mt-16">
                <h3 class="font-display text-2xl font-bold text-nexus-navy-950 dark:text-white mb-8">Related Articles</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group block p-4 rounded-xl bg-gray-50 dark:bg-nexus-navy-900 hover:bg-gray-100 dark:hover:bg-nexus-navy-800 transition-colors">
                            <h4 class="font-semibold text-nexus-navy-950 dark:text-white group-hover:text-nexus-cyan transition-colors">{{ $related->title }}</h4>
                            <p class="text-sm text-nexus-navy-400 mt-2">{{ $related->published_at?->format('M j, Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>

@include('components.newsletter')
@endsection
