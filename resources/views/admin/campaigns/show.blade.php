@extends('layouts.admin')
@section('title', $campaign->name)
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">{{ $campaign->name }}</h1>
        <div class="space-x-2">
            @if($campaign->status !== 'sent')
            <form action="{{ route('admin.campaigns.send', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Send to all subscribers?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">Send Now</button>
            </form>
            @endif
            <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Edit</a>
        </div>
    </div>
    <div class="grid grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Status</p><p class="text-lg font-bold">{{ ucfirst($campaign->status) }}</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Sent</p><p class="text-lg font-bold">{{ number_format($campaign->sent_count) }}</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Open Rate</p><p class="text-lg font-bold text-[#06B6D4]">{{ $campaign->open_rate }}%</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Click Rate</p><p class="text-lg font-bold text-[#06B6D4]">{{ $campaign->click_rate }}%</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Bounce Rate</p><p class="text-lg font-bold text-red-500">{{ $campaign->bounce_rate }}%</p></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-sm font-medium text-gray-500 mb-2">Subject</h2>
        <p class="text-gray-900 font-semibold mb-4">{{ $campaign->subject }}</p>
        <h2 class="text-sm font-medium text-gray-500 mb-2">Content Preview</h2>
        <div class="border border-gray-200 rounded-lg p-4 prose max-w-none">{!! $campaign->html_content !!}</div>
    </div>
</div>
@endsection
