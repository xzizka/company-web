<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | NexusCore Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full bg-gray-50 dark:bg-nexus-dark font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex h-full">
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-nexus-navy-950 border-r border-nexus-navy-800 flex flex-col transition-transform duration-300 lg:translate-x-0 overflow-y-auto">
            <div class="flex items-center gap-2 px-6 h-16 border-b border-nexus-navy-800 flex-shrink-0">
                <div class="w-8 h-8 bg-gradient-to-br from-nexus-cyan to-nexus-orange rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span class="font-display font-bold text-white text-lg">NexusCore</span>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.pages.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Pages
                </a>
                <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.blog.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Blog
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Services
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Products
                </a>
                <a href="{{ route('admin.pricing.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.pricing.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pricing
                </a>
                <a href="{{ route('admin.team.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.team.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Team
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.testimonials.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Testimonials
                </a>
                <a href="{{ route('admin.careers.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.careers.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Careers
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.faqs.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    FAQs
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-nexus-cyan/10 text-nexus-cyan' : 'text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>
            </nav>

            <div class="px-3 py-4 border-t border-nexus-navy-800">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-3 min-h-[44px] text-sm font-medium text-nexus-navy-300 hover:bg-nexus-navy-800 hover:text-white rounded-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    View Site
                </a>
            </div>
        </aside>

        <div class="flex-1 lg:ml-64 flex flex-col min-h-full">
            <header class="sticky top-0 z-30 bg-white dark:bg-nexus-navy-950 border-b border-gray-200 dark:border-nexus-navy-800 h-16 flex items-center px-4 sm:px-6 lg:px-8">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden min-h-[44px] min-w-[44px] flex items-center justify-center -ml-2 text-nexus-navy-600 dark:text-nexus-navy-300" aria-label="Toggle sidebar">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="flex-1 min-w-0">
                    <h1 class="text-lg font-semibold text-nexus-navy-950 dark:text-white truncate">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3 ml-4">
                    <span class="text-sm text-nexus-navy-500 dark:text-nexus-navy-400 hidden sm:inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-sm text-nexus-navy-400 hover:text-nexus-cyan transition-colors">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 admin-content">
                @if(session('success'))
                    <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 bg-black/50 lg:hidden" x-cloak></div>

    @stack('scripts')
</body>
</html>
