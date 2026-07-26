@if(config('app.debug'))
<div class="fixed bottom-4 right-4 z-50">
    <button
        x-data="{ open: false }"
        @click="open = !open"
        class="w-10 h-10 bg-gray-900 text-green-400 rounded-lg flex items-center justify-center text-xs font-mono shadow-lg hover:bg-gray-800 transition-colors"
        title="Performance Metrics"
        aria-label="Toggle performance metrics"
    >
        P
    </button>
    <div
        x-show="open"
        x-transition
        x-cloak
        class="absolute bottom-12 right-0 bg-gray-900 text-green-400 rounded-lg p-4 text-xs font-mono shadow-xl min-w-[200px]"
    >
        <div class="space-y-1">
            <div>Page: <span class="text-white">{{ $page ?: request()->route()?->getName() ?? 'unknown' }}</span></div>
            <div>Memory: <span class="text-white" id="memory-usage">--</span></div>
            <div>Load: <span class="text-white" id="page-load">--</span></div>
        </div>
    </div>
</div>
<script>
    window.addEventListener('load', () => {
        const memoryEl = document.getElementById('memory-usage');
        const loadEl = document.getElementById('page-load');
        if (memoryEl && performance.memory) {
            memoryEl.textContent = (performance.memory.usedJSHeapSize / 1048576).toFixed(1) + 'MB';
        }
        if (loadEl) {
            loadEl.textContent = (performance.now()).toFixed(0) + 'ms';
        }
    });
</script>
@endif
