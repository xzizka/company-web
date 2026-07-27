@extends('layouts.admin')
@section('title', 'Feedback Surveys')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div><h1 class="text-2xl font-bold text-gray-900">Feedback Surveys</h1></div>
        <a href="{{ route('admin.feedback.create') }}" class="bg-[#06B6D4] text-white px-4 py-2 rounded-lg hover:bg-[#0891B2]">Create Survey</a>
    </div>
    @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>@endif
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Responses</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg Score</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($surveys as $survey)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $survey->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ ucfirst($survey->type) }}</td>
                    <td class="px-6 py-4 text-sm">{{ $survey->is_active ? '✅' : '❌' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $survey->responses_count }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $survey->average_score ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.feedback.show', $survey) }}" class="text-[#06B6D4] hover:text-[#0891B2] text-sm">View</a>
                        <a href="{{ route('admin.feedback.edit', $survey) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.feedback.export', $survey) }}" method="GET" class="inline"><button type="submit" class="text-green-600 hover:text-green-900 text-sm">CSV</button></form>
                        <form action="{{ route('admin.feedback.destroy', $survey) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No surveys yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $surveys->links() }}</div>
</div>
@endsection
