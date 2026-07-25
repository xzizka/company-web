@props([
    'items' => [],
    'class' => '',
])

@if(count($items) > 0)
    <nav aria-label="Breadcrumb" @class(['py-4', $class])>
        <ol class="flex items-center flex-wrap gap-2 text-sm">
            <li>
                <a href="{{ route('home') }}" class="text-nexus-navy-400 hover:text-nexus-cyan dark:text-nexus-navy-500 dark:hover:text-nexus-cyan transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </a>
            </li>

            @foreach($items as $index => $item)
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-nexus-navy-300 dark:text-nexus-navy-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M9 5l7 7-7 7"/>
                    </svg>

                    @if($index === count($items) - 1)
                        <span class="text-nexus-navy-700 dark:text-nexus-navy-200 font-medium">
                            {{ $item['label'] }}
                        </span>
                    @else
                        <a href="{{ $item['href'] ?? '#' }}" class="text-nexus-navy-400 hover:text-nexus-cyan dark:text-nexus-navy-500 dark:hover:text-nexus-cyan transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
