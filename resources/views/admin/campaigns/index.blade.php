@extends('layouts.admin')
@section('title', 'Email Campaigns')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div><h1 class="text-2xl font-bold text-gray-900">Email Campaigns</h1></div>
        <a href="{{ route('admin.campaigns.create') }}" class="bg-[#06B6D4] text-white px-4 py-2 rounded-lg hover:bg-[#0891B2]">Create Campaign</a>
    </div>
    @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>@endif
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sent</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Open Rate</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Click Rate</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($campaigns as $campaign)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $campaign->name }}</td>
                    <td class="px-6 py-4">
                        @php $colors = ['draft' => 'gray', 'scheduled' => 'yellow', 'sent' => 'green']; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $colors[$campaign->status] ?? 'gray' }}-100 text-{{ $colors[$campaign->status] ?? 'gray' }}-800">{{ ucfirst($campaign->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($campaign->sent_count) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->open_rate }}%</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $campaign->click_rate }}%</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        @if($campaign->status !== 'sent')
                        <form action="{{ route('admin.campaigns.send', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Send this campaign to all subscribers?')">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-900 text-sm">Send</button>
                        </form>
                        @endif
                        <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No campaigns yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $campaigns->links() }}</div>
</div>
@endsection
