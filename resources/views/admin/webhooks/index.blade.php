@extends('layouts.admin')

@section('title', 'Webhooks')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Webhooks</h1>
            <p class="text-gray-600 mt-1">Manage outgoing webhook integrations</p>
        </div>
        <a href="{{ route('admin.webhooks.create') }}"
           class="bg-[#06B6D4] text-white px-4 py-2 rounded-lg hover:bg-[#0891B2] transition-colors">
            Add Webhook
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">URL</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Events</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Triggered</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Failures</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($webhooks as $webhook)
                <tr>
                    <td class="px-6 py-4">
                        <span class="text-sm font-mono text-gray-900">{{ $webhook->url }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($webhook->events as $event)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $event }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($webhook->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $webhook->last_triggered_at ? $webhook->last_triggered_at->diffForHumans() : 'Never' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $webhook->failure_count }}
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <form action="{{ route('admin.webhooks.test', $webhook) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-[#06B6D4] hover:text-[#0891B2] text-sm">Test</button>
                        </form>
                        <a href="{{ route('admin.webhooks.edit', $webhook) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.webhooks.destroy', $webhook) }}" method="POST" class="inline" onsubmit="return confirm('Delete this webhook?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        No webhooks configured. Create one to get started.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $webhooks->links() }}
    </div>
</div>
@endsection
