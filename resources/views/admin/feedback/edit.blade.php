@extends('layouts.admin')
@section('title', 'Edit Survey')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Edit: {{ $survey->title }}</h1>
    <form action="{{ route('admin.feedback.update', $survey) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf @method('PUT')
        <div><label class="block text-sm font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" value="{{ old('title', $survey->title) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
        <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('description', $survey->description) }}</textarea></div>
        <div><label class="flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $survey->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-[#06B6D4] focus:ring-[#06B6D4]"><span class="ml-2 text-sm text-gray-700">Active</span></label></div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.feedback.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Update Survey</button>
        </div>
    </form>
</div>
@endsection
