@extends('layouts.admin')

@section('title', 'Create Webhook')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Create Webhook</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.webhooks.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf

        <div>
            <label for="url" class="block text-sm font-medium text-gray-700 mb-1">Webhook URL *</label>
            <input type="url" name="url" id="url" value="{{ old('url') }}" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"
                   placeholder="https://example.com/webhook">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Events *</label>
            <div class="space-y-2">
                @foreach(['blog.article.published' => 'Blog Article Published', 'contact.message.received' => 'Contact Message Received', 'newsletter.subscriber.created' => 'Newsletter Subscriber', 'webhook.test' => 'Test Event'] as $value => $label)
                <label class="flex items-center">
                    <input type="checkbox" name="events[]" value="{{ $value }}"
                           {{ in_array($value, old('events', [])) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-[#06B6D4] focus:ring-[#06B6D4]">
                    <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"
                   placeholder="Optional description">
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.webhooks.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Create Webhook</button>
        </div>
    </form>
</div>
@endsection
