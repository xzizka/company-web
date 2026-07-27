@extends('layouts.admin')
@section('title', 'Landing Pages')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Landing Pages</h1>
            <p class="text-gray-600 mt-1">Build and manage marketing landing pages</p>
        </div>
        <a href="{{ route('admin.landing-pages.create') }}" class="bg-[#06B6D4] text-white px-4 py-2 rounded-lg hover:bg-[#0891B2] transition-colors">Create Page</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Template</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Published</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conversions</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pages as $page)
                <tr>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.landing-pages.show', $page) }}" class="text-sm font-medium text-gray-900 hover:text-[#06B6D4]">{{ $page->title }}</a>
                        <p class="text-xs text-gray-500">/{{ $page->slug }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ucfirst($page->template) }}</td>
                    <td class="px-6 py-4">
                        @if($page->is_published)<span class="text-green-600 text-sm">Yes</span>@else<span class="text-gray-400 text-sm">Draft</span>@endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($page->views_count) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($page->conversions_count) }} ({{ $page->conversion_rate }}%)</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.landing-pages.edit', $page) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.landing-pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No landing pages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $pages->links() }}</div>
</div>
@endsection
