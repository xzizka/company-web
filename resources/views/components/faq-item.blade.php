@props([
    'question',
    'class' => '',
])

<div x-data="{ open: false }" @class(['border-b border-gray-200 dark:border-nexus-navy-800', $class])>
    <button @click="open = !open" class="w-full flex items-center justify-between py-5 text-left group">
        <span class="font-medium text-nexus-navy-950 dark:text-white group-hover:text-nexus-cyan transition-colors pr-4">
            {{ $question }}
        </span>
        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-nexus-cyan/10 flex items-center justify-center transition-transform" :class="{ 'rotate-180': open }">
            <svg class="w-4 h-4 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </div>
    </button>
    <div x-show="open" x-collapse x-cloak>
        <div class="pb-5 text-nexus-navy-600 dark:text-nexus-navy-300 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    </div>
</div>
