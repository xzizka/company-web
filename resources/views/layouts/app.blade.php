<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'NexusCore Technologies' }} | Intelligent Infrastructure for the AI Era</title>
    <meta name="description" content="{{ $metaDescription ?? 'NexusCore Technologies delivers cloud infrastructure and AI platform solutions from Dublin, Ireland. Scale your AI workloads with intelligent infrastructure.' }}">
    <meta name="keywords" content="cloud infrastructure, AI platform, machine learning, cloud computing, Dublin, Ireland, NexusCore">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <meta name="theme-color" content="#0F172A">

    <meta property="og:title" content="{{ $pageTitle ?? 'NexusCore Technologies' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Intelligent Infrastructure for the AI Era' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="en_IE">
    <meta property="og:site_name" content="NexusCore Technologies">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle ?? 'NexusCore Technologies' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Intelligent Infrastructure for the AI Era' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="bg-white text-nexus-navy-950 font-sans antialiased dark:bg-nexus-dark dark:text-white" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => { localStorage.setItem('darkMode', val); document.documentElement.classList.toggle('dark', val); })" :class="{ 'dark': darkMode }">

    <x-skip-to-content />

    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100 dark:bg-nexus-navy-950/80 dark:border-nexus-navy-800" x-data="{ mobileOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })" :class="{ 'shadow-lg shadow-nexus-navy-950/5 dark:shadow-black/20': scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-gradient-to-br from-nexus-cyan to-nexus-orange rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-xl text-nexus-navy-950 dark:text-white">NexusCore</span>
                </a>

                <div class="hidden lg:flex items-center gap-1">
                    @foreach([
                        ['label' => 'Services', 'route' => 'services.index', 'href' => route('services.index')],
                        ['label' => 'Products', 'route' => 'products.index', 'href' => route('products.index')],
                        ['label' => 'Case Studies', 'route' => 'case-studies.index', 'href' => route('case-studies.index')],
                        ['label' => 'Blog', 'route' => 'blog.index', 'href' => route('blog.index')],
                        ['label' => 'About', 'route' => 'about', 'href' => route('about')],
                        ['label' => 'Pricing', 'route' => 'pricing.index', 'href' => route('pricing.index')],
                    ] as $item)
                        <a href="{{ $item['href'] }}" class="px-3 py-2 text-sm font-medium text-nexus-navy-700 hover:text-nexus-cyan dark:text-nexus-navy-200 dark:hover:text-nexus-cyan transition-colors rounded-lg hover:bg-nexus-cyan/5 {{ request()->routeIs($item['route'].'*') ? 'text-nexus-cyan bg-nexus-cyan/5' : '' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ route('search.index') }}" class="text-nexus-navy-600 hover:text-nexus-cyan dark:text-nexus-navy-300 dark:hover:text-nexus-cyan transition-colors" aria-label="Search">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </a>
                    <button @click="darkMode = !darkMode" class="p-2 text-nexus-navy-600 hover:text-nexus-cyan dark:text-nexus-navy-300 dark:hover:text-nexus-cyan transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-nexus-navy-800" aria-label="Toggle dark mode">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-nexus-cyan to-nexus-cyan-600 rounded-lg hover:from-nexus-cyan-600 hover:to-nexus-cyan-700 transition-all shadow-md shadow-nexus-cyan/20 hover:shadow-lg hover:shadow-nexus-cyan/30">
                        Get Started
                    </a>
                </div>

                <button @click="mobileOpen = !mobileOpen" class="lg:hidden min-h-[44px] min-w-[44px] flex items-center justify-center text-nexus-navy-700 dark:text-nexus-navy-200" aria-label="Toggle menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden border-t border-gray-100 dark:border-nexus-navy-800 bg-white dark:bg-nexus-navy-950">
            <div class="px-4 py-3 space-y-1">
                @foreach([
                    ['label' => 'Services', 'href' => route('services.index')],
                    ['label' => 'Products', 'href' => route('products.index')],
                    ['label' => 'Case Studies', 'href' => route('case-studies.index')],
                    ['label' => 'Blog', 'href' => route('blog.index')],
                    ['label' => 'About', 'href' => route('about')],
                    ['label' => 'Pricing', 'href' => route('pricing.index')],
                    ['label' => 'Careers', 'href' => route('careers.index')],
                    ['label' => 'Contact', 'href' => route('contact.index')],
                ] as $item)
                    <a href="{{ $item['href'] }}" class="block px-3 py-3 min-h-[44px] flex items-center text-base font-medium text-nexus-navy-700 hover:text-nexus-cyan hover:bg-nexus-cyan/5 dark:text-nexus-navy-200 dark:hover:text-nexus-cyan rounded-lg transition-colors">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-2 pb-1 flex items-center gap-3">
                    <a href="{{ route('search.index') }}" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-nexus-navy-600 hover:text-nexus-cyan dark:text-nexus-navy-300 dark:hover:text-nexus-cyan rounded-lg" aria-label="Search">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </a>
                    <button @click="darkMode = !darkMode" class="min-h-[44px] min-w-[44px] flex items-center justify-center text-nexus-navy-600 hover:text-nexus-cyan dark:text-nexus-navy-300 dark:hover:text-nexus-cyan rounded-lg">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-nexus-cyan to-nexus-cyan-600 rounded-lg w-full">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main id="main-content" class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-nexus-navy-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 bg-gradient-to-br from-nexus-cyan to-nexus-orange rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <span class="font-display font-bold text-xl">NexusCore</span>
                    </a>
                    <p class="text-nexus-navy-300 text-sm leading-relaxed mb-6">
                        Intelligent Infrastructure for the AI Era. From our Dublin headquarters, we power the next generation of AI-driven businesses worldwide.
                    </p>
                    <div class="flex gap-4">
                        <a href="https://linkedin.com/company/nexuscore" class="text-nexus-navy-400 hover:text-nexus-cyan transition-colors" aria-label="LinkedIn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="https://twitter.com/nexuscore" class="text-nexus-navy-400 hover:text-nexus-cyan transition-colors" aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://github.com/nexuscore" class="text-nexus-navy-400 hover:text-nexus-cyan transition-colors" aria-label="GitHub">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider text-nexus-cyan mb-4">Products</h3>
                    <ul class="space-y-2.5">
                        @foreach([
                            ['NexusCore Cloud', route('products.index')],
                            ['NexusCore AI Engine', route('products.index')],
                            ['NexusCore Shield', route('products.index')],
                            ['Platform Overview', route('products.index')],
                            ['Integrations', route('products.index')],
                            ['Pricing', route('pricing.index')],
                        ] as [$label, $href])
                            <li><a href="{{ $href }}" class="text-nexus-navy-300 hover:text-white text-sm transition-colors">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider text-nexus-cyan mb-4">Company</h3>
                    <ul class="space-y-2.5">
                        @foreach([
                            ['About', route('about')],
                            ['Careers', route('careers.index')],
                            ['Blog', route('blog.index')],
                            ['Contact', route('contact.index')],
                            ['Case Studies', route('case-studies.index')],
                            ['FAQ', route('faq.index')],
                        ] as [$label, $href])
                            <li><a href="{{ $href }}" class="text-nexus-navy-300 hover:text-white text-sm transition-colors">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-semibold text-sm uppercase tracking-wider text-nexus-cyan mb-4">Stay Updated</h3>
                    <p class="text-nexus-navy-300 text-sm mb-4">Subscribe to our newsletter for the latest in AI infrastructure.</p>
                    <form class="flex flex-col sm:flex-row gap-2" action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="your@email.com" class="flex-1 px-3 py-2.5 min-h-[44px] bg-nexus-navy-800 border border-nexus-navy-700 rounded-lg text-sm text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan transition-colors" required>
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] bg-nexus-cyan text-nexus-navy-950 font-semibold text-sm rounded-lg hover:bg-nexus-cyan-600 transition-colors whitespace-nowrap">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-nexus-navy-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 pb-safe">
                <p class="text-nexus-navy-400 text-sm text-center md:text-left">&copy; {{ date('Y') }} NexusCore Technologies Ltd. All rights reserved. Registered in Ireland.</p>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                    <a href="{{ route('privacy-policy') }}" class="text-nexus-navy-400 hover:text-nexus-cyan text-sm transition-colors">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="text-nexus-navy-400 hover:text-nexus-cyan text-sm transition-colors">Terms of Service</a>
                    <a href="{{ route('faq.index') }}" class="text-nexus-navy-400 hover:text-nexus-cyan text-sm transition-colors">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

    <button id="back-to-top" @click="window.scrollTo({ top: 0, behavior: 'smooth' })" class="fixed bottom-6 right-6 sm:bottom-8 sm:right-8 z-50 w-12 h-12 bg-nexus-cyan text-nexus-navy-950 rounded-full shadow-lg shadow-nexus-cyan/30 flex items-center justify-center transition-all duration-300 opacity-0 pointer-events-none hover:bg-nexus-cyan-600 hover:scale-110" aria-label="Back to top">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <x-performance-metrics />

    @stack('scripts')
</body>
</html>
