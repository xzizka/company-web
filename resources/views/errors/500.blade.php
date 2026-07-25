@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32 min-h-screen flex items-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="relative mb-8">
            <h1 class="font-display text-[10rem] sm:text-[14rem] lg:text-[18rem] font-bold text-nexus-navy-100 dark:text-nexus-navy-900 leading-none select-none">500</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-24 h-24 sm:w-32 sm:h-32 text-nexus-orange animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
        </div>

        <h2 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 dark:text-white mb-4">Something Went Wrong</h2>
        <p class="text-nexus-navy-500 text-lg mb-10 max-w-lg mx-auto">Our team has been notified and is working to resolve the issue. Please try again in a few moments.</p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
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
    </div>
</section>
@endsection
