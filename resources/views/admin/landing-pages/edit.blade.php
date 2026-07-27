@extends('layouts.admin')
@section('title', 'Edit Landing Page')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Edit: {{ $page->title }}</h1>
    <form action="{{ route('admin.landing-pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
        </div>
        <div>
            <label for="headline" class="block text-sm font-medium text-gray-700 mb-1">Headline</label>
            <input type="text" name="headline" id="headline" value="{{ old('headline', $page->headline) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
        </div>
        <div>
            <label for="subheadline" class="block text-sm font-medium text-gray-700 mb-1">Subheadline</label>
            <textarea name="subheadline" id="subheadline" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('subheadline', $page->subheadline) }}</textarea>
        </div>
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content (HTML)</label>
            <textarea name="content" id="content" rows="8" class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('content', $page->content) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="cta_text" class="block text-sm font-medium text-gray-700 mb-1">CTA Button Text</label>
                <input type="text" name="cta_text" value="{{ old('cta_text', $page->cta_text) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            </div>
            <div>
                <label for="cta_url" class="block text-sm font-medium text-gray-700 mb-1">CTA URL</label>
                <input type="url" name="cta_url" value="{{ old('cta_url', $page->cta_url) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="template" class="block text-sm font-medium text-gray-700 mb-1">Template</label>
                <select name="template" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    @foreach(['default' => 'Default', 'minimal' => 'Minimal', 'split' => 'Split', 'video' => 'Video'] as $val => $label)
                        <option value="{{ $val }}" {{ old('template', $page->template) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                <input type="file" name="featured_image" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            </div>
            <div>
                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            </div>
        </div>
        <div>
            <label class="flex items-center">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published) ? 'checked' : '' }} class="rounded border-gray-300 text-[#06B6D4] focus:ring-[#06B6D4]">
                <span class="ml-2 text-sm text-gray-700">Published</span>
            </label>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.landing-pages.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Update Page</button>
        </div>
    </form>
</div>
@endsection
