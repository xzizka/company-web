@extends('layouts.admin')
@section('title', 'Edit Campaign')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Edit: {{ $campaign->name }}</h1>
    <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $campaign->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label><input type="text" name="subject" value="{{ old('subject', $campaign->subject) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
        </div>
        <div><label class="block text-sm font-medium text-gray-700 mb-1">HTML Content *</label><textarea name="html_content" rows="12" required class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('html_content', $campaign->html_content) }}</textarea></div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.campaigns.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Update Campaign</button>
        </div>
    </form>
</div>
@endsection
