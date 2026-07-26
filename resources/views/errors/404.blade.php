@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32 min-h-screen flex items-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="relative mb-8">
            <h1 class="font-display text-[10rem] sm:text-[14rem] lg:text-[18rem] font-bold text-nexus-navy-100 dark:text-nexus-navy-900 leading-none select-none">404</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="relative" x-data="{ rotate: 0 }" x-init="setInterval(() => rotate += 1, 50)">
                    <svg class="w-24 h-24 sm:w-32 sm:h-32 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" :style="`transform: rotate(${rotate}deg)`">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white mb-4">Page Not Found</h2>
        <p class="text-nexus-navy-500 text-lg mb-10 max-w-lg mx-auto">The page you are looking for does not exist or has been moved. Let's get you back on track.</p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
            <a href="{{ route('home') }}" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/20">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Go Home
            </a>
            <a href="{{ route('contact.index') }}" class="inline-flex items-center px-8 py-4 border-2 border-nexus-navy-200 text-nexus-navy-900 font-semibold rounded-xl hover:border-nexus-cyan hover:text-nexus-cyan transition-all">
                Contact Support
            </a>
        </div>

        <form action="{{ route('search.index') }}" method="GET" class="max-w-md mx-auto">
            <div class="flex gap-2">
                <input type="search" name="q" placeholder="Search our site..." class="flex-1 px-5 py-3.5 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all">
                <button type="submit" class="px-6 py-3.5 bg-nexus-navy-950 text-white font-semibold rounded-xl hover:bg-nexus-navy-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
