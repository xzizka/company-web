@extends('layouts.admin')
@section('title', $page->title . ' - Landing Page')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $page->title }}</h1>
            <p class="text-gray-600 mt-1">/{{ $page->slug }} | Template: {{ ucfirst($page->template) }}</p>
        </div>
        <div class="space-x-2">
            <a href="{{ route('admin.landing-pages.edit', $page) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Edit</a>
        </div>
    </div>
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Status</p>
            <p class="text-lg font-bold {{ $page->is_published ? 'text-green-600' : 'text-gray-400' }}">{{ $page->is_published ? 'Published' : 'Draft' }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Views</p>
            <p class="text-lg font-bold text-gray-900">{{ number_format($page->views_count) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Conversions</p>
            <p class="text-lg font-bold text-gray-900">{{ number_format($page->conversions_count) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Conv. Rate</p>
            <p class="text-lg font-bold text-[#06B6D4]">{{ $page->conversion_rate }}%</p>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">{{ $page->headline }}</h2>
        <p class="text-gray-600 mb-4">{{ $page->subheadline }}</p>
        <div class="prose max-w-none">{!! $page->content !!}</div>
    </div>
</div>
@endsection
