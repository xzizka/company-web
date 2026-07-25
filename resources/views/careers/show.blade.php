@extends('layouts.app')

@section('content')
<article class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <x-breadcrumb :items="[
                ['label' => 'Careers', 'href' => route('careers.index')],
                ['label' => $position->title],
            ]" />
        </div>

        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-nexus-cyan/10 text-nexus-cyan">{{ ucfirst($position->type) }}</span>
                @if($position->department)
                    <span class="text-nexus-navy-400 text-sm">{{ $position->department }}</span>
                @endif
            </div>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 mb-4">{{ $position->title }}</h1>

            <div class="flex flex-wrap items-center gap-6 text-sm text-nexus-navy-500">
                @if($position->location)
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $position->location }}
                    </span>
                @endif
                @if($position->salary_range)
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $position->salary_range }}
                    </span>
                @endif
                @if($position->department)
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $position->department }}
                    </span>
                @endif
            </div>
        </div>

        <div class="prose prose-lg max-w-none text-nexus-navy-600 mb-12">
            {!! $position->description !!}
        </div>

        @if($position->requirements && count($position->requirements) > 0)
            <div class="mb-12">
                <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-6">Requirements</h3>
                <ul class="space-y-3">
                    @foreach($position->requirements as $req)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-nexus-cyan flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                            <span class="text-nexus-navy-600">{{ $req }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($position->benefits && count($position->benefits) > 0)
            <div class="mb-12">
                <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-6">Benefits</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($position->benefits as $benefit)
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <svg class="w-5 h-5 text-nexus-cyan flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                            <span class="text-nexus-navy-700 text-sm font-medium">{{ $benefit }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-nexus-navy-950 rounded-2xl p-8 lg:p-12 relative overflow-hidden">
            <div class="absolute inset-0 mesh-gradient opacity-30"></div>
            <div class="relative">
                <h3 class="font-display text-2xl font-bold text-white mb-2">Apply for this Role</h3>
                <p class="text-nexus-navy-300 mb-8">Submit your application and we will get back to you within 5 business days.</p>

                <form action="{{ route('careers.apply', $position->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="job_title" value="{{ $position->title }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-nexus-navy-300 mb-2">Full Name *</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" placeholder="Your full name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-nexus-navy-300 mb-2">Email Address *</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" placeholder="your@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-nexus-navy-300 mb-2">Phone Number</label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" placeholder="+353 87 123 4567">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-nexus-navy-300 mb-2">Resume / CV *</label>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" required class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-nexus-cyan file:text-nexus-navy-950 hover:file:bg-nexus-cyan-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-nexus-navy-300 mb-2">Cover Letter</label>
                        <textarea name="cover_letter" rows="5" class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all resize-none" placeholder="Tell us why you are interested in this role and what makes you a great fit..."></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/30">
                        Submit Application
                    </button>
                </form>
            </div>
        </div>
    </div>
</article>
@endsection
