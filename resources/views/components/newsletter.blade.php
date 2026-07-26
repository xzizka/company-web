@props([
    'title' => 'Stay Updated',
    'description' => 'Get the latest insights on AI infrastructure, delivered to your inbox.',
])

<section class="py-16 bg-nexus-navy-950 relative overflow-hidden">
    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
    <div class="relative z-10 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-white mb-3">{{ $title }}</h2>
        <p class="text-nexus-navy-300 mb-8">{{ $description }}</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
            @csrf
            <input
                type="email"
                name="email"
                required
                placeholder="Enter your email"
                class="flex-1 px-4 py-3 min-h-[44px] rounded-xl bg-white/10 border border-white/20 text-white placeholder-nexus-navy-400 focus:outline-none focus:ring-2 focus:ring-nexus-cyan focus:border-transparent"
                aria-label="Email address for newsletter"
            >
            <button type="submit" class="px-6 py-3 min-h-[44px] bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-colors whitespace-nowrap">
                Subscribe
            </button>
        </form>
        @error('email')
            <p class="mt-3 text-red-400 text-sm">{{ $message }}</p>
        @enderror
        <p class="text-xs text-nexus-navy-500 mt-4">No spam. Unsubscribe anytime. We respect your privacy.</p>
    </div>
</section>
