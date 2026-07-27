@extends('layouts.admin')
@section('title', 'A/B Tests')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">A/B Tests</h1>
            <p class="text-gray-600 mt-1">Manage split tests for optimization</p>
        </div>
        <a href="{{ route('admin.ab-tests.create') }}" class="bg-[#06B6D4] text-white px-4 py-2 rounded-lg hover:bg-[#0891B2] transition-colors">Create Test</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Variants</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Traffic</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tests as $test)
                <tr>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.ab-tests.show', $test) }}" class="text-sm font-medium text-gray-900 hover:text-[#06B6D4]">{{ $test->name }}</a>
                        <p class="text-xs text-gray-500">{{ $test->description ?? 'No description' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @php $colors = ['draft' => 'gray', 'active' => 'green', 'paused' => 'yellow', 'completed' => 'blue']; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $colors[$test->status] ?? 'gray' }}-100 text-{{ $colors[$test->status] ?? 'gray' }}-800">{{ ucfirst($test->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ count($test->variants ?? []) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $test->traffic_percentage }}%</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.ab-tests.edit', $test) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.ab-tests.destroy', $test) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">No A/B tests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $tests->links() }}</div>
</div>
@endsection
