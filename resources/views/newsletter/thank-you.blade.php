@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-20 h-20 rounded-full bg-nexus-cyan/10 flex items-center justify-center mx-auto mb-8">
            <svg class="w-10 h-10 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 mb-4">You're Subscribed!</h1>
        <p class="text-nexus-navy-600 text-lg mb-8">Thank you for subscribing to the NexusCore newsletter. You will receive our next issue straight to your inbox.</p>
        <p class="text-nexus-navy-500 mb-8">Check your email for a confirmation message. If you don't see it, please check your spam folder.</p>
        <a href="{{ route('home') }}" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/20">
            Back to Home
            <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>
@endsection
