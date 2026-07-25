@props([
    'name',
    'role',
    'bio' => null,
    'avatar' => null,
    'linkedin' => null,
    'twitter' => null,
    'email' => null,
    'class' => '',
])

<div @class(['group text-center', $class])>
    <div class="relative mb-6 inline-block">
        @if($avatar)
            <img src="{{ $avatar }}" alt="{{ $name }}" class="w-32 h-32 rounded-2xl object-cover mx-auto group-hover:scale-105 transition-transform duration-300 shadow-nexus">
        @else
            <div class="w-32 h-32 rounded-2xl bg-gradient-to-br from-nexus-cyan to-nexus-orange mx-auto flex items-center justify-center text-white text-3xl font-bold font-display shadow-glow group-hover:shadow-glow-lg transition-shadow duration-300">
                {{ strtoupper(substr($name, 0, 2)) }}
            </div>
        @endif
        <div class="absolute inset-0 rounded-2xl bg-nexus-navy-950/0 group-hover:bg-nexus-navy-950/10 transition-colors duration-300"></div>
    </div>

    <h3 class="font-display text-lg font-semibold text-nexus-navy-950 dark:text-white mb-1">{{ $name }}</h3>
    <p class="text-nexus-cyan text-sm font-medium mb-3">{{ $role }}</p>

    @if($bio)
        <p class="text-nexus-navy-500 dark:text-nexus-navy-400 text-sm leading-relaxed mb-4 max-w-xs mx-auto">{{ $bio }}</p>
    @endif

    <div class="flex items-center justify-center gap-3">
        @if($linkedin)
            <a href="{{ $linkedin }}" class="w-8 h-8 rounded-lg bg-nexus-navy-100 dark:bg-nexus-navy-800 flex items-center justify-center text-nexus-navy-500 dark:text-nexus-navy-400 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="LinkedIn">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
        @endif
        @if($twitter)
            <a href="{{ $twitter }}" class="w-8 h-8 rounded-lg bg-nexus-navy-100 dark:bg-nexus-navy-800 flex items-center justify-center text-nexus-navy-500 dark:text-nexus-navy-400 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Twitter">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
        @endif
        @if($email)
            <a href="mailto:{{ $email }}" class="w-8 h-8 rounded-lg bg-nexus-navy-100 dark:bg-nexus-navy-800 flex items-center justify-center text-nexus-navy-500 dark:text-nexus-navy-400 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Email">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </a>
        @endif
    </div>
</div>
