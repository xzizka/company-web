@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 mb-8">Search Results</h1>

        <form action="{{ route('search.index') }}" method="GET" class="mb-8">
            <div class="flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search NexusCore..." class="flex-1 px-5 py-3.5 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" autofocus>
                <button type="submit" class="px-6 py-3.5 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-md shadow-nexus-cyan/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>

        @if(request('q'))
            <p class="text-nexus-navy-500 text-sm mb-8">Showing results for "<span class="font-medium text-nexus-navy-950">{{ request('q') }}</span>"</p>
        @endif

        <div class="space-y-6">
            @if(request('q'))
                @foreach([
                    ['title' => 'AI Infrastructure Management', 'url' => route('services.show', 'ai-infrastructure'), 'type' => 'Service', 'excerpt' => 'Fully managed GPU and CPU infrastructure optimized for machine learning workloads. Auto-scaling, monitoring, and cost optimization included.'],
                    ['title' => 'NexusCore Compute', 'url' => route('solutions.show', 'compute'), 'type' => 'Product', 'excerpt' => 'Spin up GPU clusters in seconds. From single A100s to multi-node H100 supercomputers, fully managed and auto-scaling.'],
                    ['title' => 'How We Built Auto-Scaling GPU Clusters', 'url' => route('blog.show', 'auto-scaling-gpu-clusters'), 'type' => 'Blog Post', 'excerpt' => 'A deep-dive into the architecture behind our auto-scaling GPU infrastructure that handles thousands of concurrent training jobs.'],
                ] as $result)
                    <a href="{{ $result['url'] }}" class="block p-6 bg-white rounded-xl border border-gray-100 shadow-nexus hover:shadow-lg hover:-translate-y-0.5 hover:border-nexus-cyan/30 transition-all duration-300 group">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan mb-2">{{ $result['type'] }}</span>
                        <h3 class="font-display text-lg font-semibold text-nexus-navy-950 group-hover:text-nexus-cyan transition-colors mb-2">{{ $result['title'] }}</h3>
                        <p class="text-nexus-navy-500 text-sm leading-relaxed">{{ $result['excerpt'] }}</p>
                        <span class="inline-flex items-center text-nexus-cyan text-sm font-semibold mt-3">
                            {{ $result['url'] }}
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </a>
                @endforeach
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-nexus-navy-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-2">Search Our Site</h3>
                    <p class="text-nexus-navy-500">Enter a search term above to find content across our platform, blog, and documentation.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
