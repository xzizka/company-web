@extends('layouts.admin')

@section('title', 'Webhook Details')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Webhook Details</h1>
        <div class="space-x-2">
            <a href="{{ route('admin.webhooks.edit', $webhook) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Edit</a>
            <form action="{{ route('admin.webhooks.test', $webhook) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2] text-sm">Send Test</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 space-y-4">
        <div>
            <label class="text-sm font-medium text-gray-500">URL</label>
            <p class="font-mono text-sm text-gray-900">{{ $webhook->url }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-500">Events</label>
            <div class="flex flex-wrap gap-1 mt-1">
                @foreach($webhook->events as $event)
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">{{ $event }}</span>
                @endforeach
            </div>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-500">Status</label>
            <p>
                @if($webhook->is_active)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
                @endif
            </p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-500">Last Triggered</label>
            <p class="text-sm text-gray-900">{{ $webhook->last_triggered_at ? $webhook->last_triggered_at->format('Y-m-d H:i:s') : 'Never' }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-500">Failure Count</label>
            <p class="text-sm text-gray-900">{{ $webhook->failure_count }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-500">Secret</label>
            <code class="text-xs text-gray-600 break-all">{{ $webhook->secret }}</code>
        </div>
        @if($webhook->description)
        <div>
            <label class="text-sm font-medium text-gray-500">Description</label>
            <p class="text-sm text-gray-900">{{ $webhook->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
