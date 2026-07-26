@extends('layouts.admin')

@section('title', 'Dashboard | Admin')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Welcome back, {{ auth()->user()->name }}. Here's what's happening.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center px-4 py-2 bg-cyan-600 text-white rounded-lg text-sm font-medium hover:bg-cyan-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Post
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label' => 'Blog Posts', 'value' => $totalPosts ?? 0, 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z', 'color' => 'cyan', 'change' => '+3 this month'],
                ['label' => 'Team Members', 'value' => $totalTeam ?? 0, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'blue', 'change' => '+2 this quarter'],
                ['label' => 'Services', 'value' => $totalServices ?? 0, 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'green', 'change' => 'Active'],
                ['label' => 'Contact Messages', 'value' => $totalContacts ?? 0, 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'color' => 'orange', 'change' => '+5 today'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $stat['label'] }}</div>
                <div class="text-xs text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400 mt-2">{{ $stat['change'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Blog Posts --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Blog Posts</h2>
                <a href="{{ route('admin.blog.index') }}" class="text-sm text-cyan-600 hover:text-cyan-700 font-medium">View all</a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentPosts ?? [] as $post)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('admin.blog.edit', $post->id) }}" class="text-sm font-medium text-gray-900 dark:text-white hover:text-cyan-600 transition-colors truncate block">
                                {{ $post->title }}
                            </a>
                            <div class="flex items-center gap-2 mt-1">
                                @if($post->status)
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $post->status === 'published' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                @endif
                                @if($post->category)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $post->category->name }}</span>
                                @endif
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $post->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.blog.edit', $post->id) }}" class="ml-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                        <p>No blog posts yet.</p>
                        <a href="{{ route('admin.blog.create') }}" class="text-cyan-600 hover:text-cyan-700 font-medium text-sm mt-2 inline-block">Create your first post</a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
            </div>
            <div class="p-4 space-y-2">
                @php
                    $actions = [
                        ['route' => 'admin.blog.create', 'label' => 'New Blog Post', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'color' => 'cyan'],
                        ['route' => 'admin.team.create', 'label' => 'Add Team Member', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'color' => 'blue'],
                        ['route' => 'admin.services.create', 'label' => 'New Service', 'icon' => 'M12 6v6m0 0v6m0-6h6m-6 0H6', 'color' => 'green'],
                        ['route' => 'admin.testimonials.create', 'label' => 'Add Testimonial', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'color' => 'orange'],
                        ['route' => 'admin.pricing.create', 'label' => 'New Pricing Plan', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'purple'],
                    ];
                @endphp

                @foreach($actions as $action)
                    <a href="{{ route($action['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-{{ $action['color'] }}-100 dark:bg-{{ $action['color'] }}-900/30 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5 text-{{ $action['color'] }}-600 dark:text-{{ $action['color'] }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white">{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </div>

            {{-- Recent Messages --}}
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Recent Messages</h3>
                @forelse($recentMessages ?? [] as $message)
                    <div class="flex items-start gap-3 py-2">
                        <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-xs font-bold text-gray-600 dark:text-gray-300 flex-shrink-0">
                            {{ strtoupper(substr($message->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-700 dark:text-gray-300 font-medium truncate">{{ $message->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $message->subject ?? $message->message }}</p>
                        </div>
                        <span class="text-xs text-gray-400 dark:text-gray-500 flex-shrink-0">{{ $message->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-2">No messages yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Content Overview --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $contentStats = [
                ['label' => 'Published Posts', 'value' => $publishedPosts ?? 0, 'route' => 'admin.blog.index', 'color' => 'green'],
                ['label' => 'Draft Posts', 'value' => $draftPosts ?? 0, 'route' => 'admin.blog.index', 'color' => 'yellow'],
                ['label' => 'Customers', 'value' => $totalCustomers ?? 0, 'route' => 'admin.customers.index', 'color' => 'purple'],
                ['label' => 'Testimonials', 'value' => $totalTestimonials ?? 0, 'route' => 'admin.testimonials.index', 'color' => 'pink'],
            ];
        @endphp

        @foreach($contentStats as $cs)
            <a href="{{ route($cs['route']) }}" class="block bg-white dark:bg-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $cs['value'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $cs['label'] }}</div>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-{{ $cs['color'] }}-100 dark:bg-{{ $cs['color'] }}-900/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-{{ $cs['color'] }}-600 dark:text-{{ $cs['color'] }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
