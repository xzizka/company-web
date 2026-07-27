@extends('layouts.admin')
@section('title', 'SEO Audit')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div><h1 class="text-2xl font-bold text-gray-900">SEO Audit</h1><p class="text-gray-600 mt-1">Content SEO health check</p></div>
        <a href="{{ route('admin.seo-audit.index') }}" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2] text-sm">Re-run Audit</a>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">SEO Score</p>
            <p class="text-3xl font-bold {{ $audit['score'] >= 80 ? 'text-green-600' : ($audit['score'] >= 50 ? 'text-yellow-500' : 'text-red-600') }}">{{ $audit['score'] }}/100</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Total Issues</p>
            <p class="text-3xl font-bold text-gray-900">{{ $audit['summary']['total_issues'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">High Priority</p>
            <p class="text-3xl font-bold text-red-600">{{ $audit['summary']['high'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Medium/Low</p>
            <p class="text-3xl font-bold text-yellow-500">{{ $audit['summary']['medium'] + $audit['summary']['low'] }}</p>
        </div>
    </div>

    @if(count($audit['issues']) > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Issues Found</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Severity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Content</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($audit['issues'] as $issue)
                <tr>
                    <td class="px-6 py-4">
                        @php $sevColors = ['high' => 'red', 'medium' => 'yellow', 'low' => 'gray']; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $sevColors[$issue['severity']] }}-100 text-{{ $sevColors[$issue['severity']] }}-800">{{ ucfirst($issue['severity']) }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ str_replace('_', ' ', ucfirst($issue['type'])) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $issue['model'] }} #{{ $issue['id'] }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $issue['title'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900">All Clear!</h3>
        <p class="text-gray-500">No SEO issues found. All content has proper meta tags.</p>
    </div>
    @endif
</div>
@endsection
