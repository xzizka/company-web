@extends('layouts.admin')

@section('title', 'Analytics | Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Analytics</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track page views and user engagement.</p>
        </div>
        <div class="flex items-center gap-3">
            <select onchange="window.location.href='?period='+this.value" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm">
                <option value="7" {{ $period == 7 ? 'selected' : '' }}>Last 7 days</option>
                <option value="30" {{ $period == 30 ? 'selected' : '' }}>Last 30 days</option>
                <option value="90" {{ $period == 90 ? 'selected' : '' }}>Last 90 days</option>
            </select>
            <a href="{{ route('admin.analytics.export', ['period' => $period]) }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalViews) }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Page Views</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-cyan-600 dark:text-cyan-400">{{ number_format($uniqueViews) }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Unique Visitors</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $totalViews > 0 ? round(($uniqueViews / $totalViews) * 100) : 0 }}%</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Unique Rate</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
            @php $avgDaily = $period > 0 ? round($totalViews / $period) : 0; @endphp
            <div class="text-3xl font-bold text-orange-600 dark:text-orange-400">{{ number_format($avgDaily) }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Avg. Daily Views</div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Daily Views Chart --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Daily Views</h2>
            </div>
            <div class="p-6">
                <div class="space-y-2" x-data="{ }">
                    @php $maxViews = max($dailyViews->pluck('total')->concat([1])->toArray()); @endphp
                    @forelse($dailyViews as $day)
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-gray-500 w-20 text-right">{{ \Carbon\Carbon::parse($day->date)->format('M d') }}</span>
                            <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-5 overflow-hidden">
                                <div class="bg-cyan-500 h-full rounded-full transition-all" style="width: {{ ($day->total / $maxViews) * 100 }}%"></div>
                            </div>
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300 w-16 text-right">{{ number_format($day->total) }} <span class="text-gray-400">({{ number_format($day->unique_views ?? 0) }}u)</span></span>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400 text-center py-8">No data available for this period.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Device Stats --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Devices</h2>
            </div>
            <div class="p-6 space-y-4">
                @php $totalDevice = $deviceStats->sum('count') ?: 1; @endphp
                @forelse($deviceStats as $stat)
                    @php $pct = round(($stat->count / $totalDevice) * 100); @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700 dark:text-gray-300 capitalize">{{ $stat->device_type ?? 'Unknown' }}</span>
                            <span class="text-gray-500 dark:text-gray-400">{{ $pct }}% ({{ number_format($stat->count) }})</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-blue-500 h-full rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-center py-4">No device data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Top Pages & Referrers --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top Pages --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top Pages</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($topPages as $page)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $page->url }}</p>
                        </div>
                        <div class="ml-4 text-right">
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($page->views) }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 block">{{ number_format($page->unique_views ?? 0) }} unique</span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No page data yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Referrers --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top Referrers</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($referrerStats as $ref)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ parse_url($ref->referrer, PHP_URL_HOST) ?? $ref->referrer }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $ref->referrer }}</p>
                        </div>
                        <span class="ml-4 text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($ref->count) }}</span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No referrer data yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Views --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Page Views</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400">Time</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400">URL</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400">Device</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400">IP</th>
                        <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400">Unique</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($recentViews as $view)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-3 text-gray-700 dark:text-gray-300 whitespace-nowrap">{{ $view->created_at->format('M d, H:i') }}</td>
                            <td class="px-6 py-3 text-gray-900 dark:text-white font-medium truncate max-w-xs">{{ $view->url }}</td>
                            <td class="px-6 py-3 text-gray-500 dark:text-gray-400 capitalize">{{ $view->device_type ?? '-' }}</td>
                            <td class="px-6 py-3 text-gray-500 dark:text-gray-400 font-mono text-xs">{{ $view->ip_address ?? '-' }}</td>
                            <td class="px-6 py-3">
                                @if($view->is_unique)
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Unique</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400">Return</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No views recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
