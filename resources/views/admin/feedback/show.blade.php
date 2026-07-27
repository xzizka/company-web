@extends('layouts.admin')
@section('title', $survey->title)
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">{{ $survey->title }}</h1>
        <div class="space-x-2">
            <a href="{{ route('admin.feedback.export', $survey) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">Export CSV</a>
            <a href="{{ route('admin.feedback.edit', $survey) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Edit</a>
        </div>
    </div>
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Total Responses</p><p class="text-lg font-bold text-gray-900">{{ $stats['total'] }}</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Average Score</p><p class="text-lg font-bold text-[#06B6D4]">{{ $stats['average_score'] ?? 'N/A' }}</p></div>
        <div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-gray-500">Status</p><p class="text-lg font-bold">{{ $survey->is_active ? 'Active' : 'Inactive' }}</p></div>
    </div>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($responses as $response)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-500">#{{ $response->id }}</td>
                    <td class="px-6 py-4 text-sm font-medium">{{ $response->score ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $response->comment ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $response->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">No responses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $responses->links() }}</div>
</div>
@endsection
