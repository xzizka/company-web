@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-nexus-navy-950 mb-8">{{ $pageTitle ?? 'Page' }}</h1>
        <div class="prose prose-lg prose-nexus max-w-none text-nexus-navy-600">
            {!! $pageContent ?? '<p>Page content will be loaded from the CMS.</p>' !!}
        </div>
    </div>
</section>
@endsection
