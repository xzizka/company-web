@extends('layouts.admin')
@section('title', $test->name)
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $test->name }}</h1>
            <p class="text-gray-600 mt-1">{{ $test->description ?? 'No description' }}</p>
        </div>
        <div class="space-x-2">
            <a href="{{ route('admin.ab-tests.edit', $test) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Edit</a>
        </div>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Status</p>
            <p class="text-lg font-bold text-gray-900">{{ ucfirst($test->status) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Total Visitors</p>
            <p class="text-lg font-bold text-gray-900">{{ $stats['total_assignments'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Conversions</p>
            <p class="text-lg font-bold text-gray-900">{{ $stats['total_conversions'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-500">Conversion Rate</p>
            <p class="text-lg font-bold text-[#06B6D4]">{{ $stats['overall_rate'] }}%</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Variant Performance</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Variant</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Visitors</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conversions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($stats['variants'] as $id => $variant)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $variant['name'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $variant['assignments'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $variant['conversions'] }}</td>
                    <td class="px-6 py-4 text-sm font-medium {{ $variant['conversion_rate'] > $stats['overall_rate'] ? 'text-green-600' : 'text-gray-600' }}">{{ $variant['conversion_rate'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
