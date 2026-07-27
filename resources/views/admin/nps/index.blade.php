@extends('layouts.admin')
@section('title', 'NPS Dashboard')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <div><h1 class="text-2xl font-bold text-gray-900">NPS Dashboard</h1><p class="text-gray-600 mt-1">Net Promoter Score tracking</p></div>
        <div class="space-x-2">
            <a href="{{ route('admin.nps.export') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">Export CSV</a>
        </div>
    </div>
    <div class="grid grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">NPS Score</p>
            <p class="text-3xl font-bold {{ $npsScore >= 50 ? 'text-green-600' : ($npsScore >= 0 ? 'text-yellow-500' : 'text-red-600') }}">{{ $npsScore }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Total Responses</p>
            <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Promoters (9-10)</p>
            <p class="text-3xl font-bold text-green-600">{{ $promoters }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Passives (7-8)</p>
            <p class="text-3xl font-bold text-yellow-500">{{ $passives }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-sm text-gray-500">Detractors (0-6)</p>
            <p class="text-3xl font-bold text-red-600">{{ $detractors }}</p>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Feedback</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentScores as $score)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-500">#{{ $score->id }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $score->score >= 9 ? 'bg-green-100 text-green-800' : ($score->score >= 7 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">{{ $score->score }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $score->category ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $score->feedback ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $score->source }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $score->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.nps.destroy', $score) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No NPS scores yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $recentScores->links() }}</div>
</div>
@endsection
