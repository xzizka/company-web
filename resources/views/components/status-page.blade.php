@props(['pageId' => null, 'componentId' => null])

@php
    $statuspageId = $pageId ?? config('integrations.statuspage.page_id', '');
    $componentId = $componentId ?? config('integrations.statuspage.component_id', '');
@endphp

@if(config('integrations.statuspage.enabled', false) && $statuspageId)
<div class="bg-white rounded-lg shadow p-6" {{ $attributes }}>
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
        <a href="https://{{ $statuspageId }}.statuspage.io/"
           target="_blank"
           rel="noopener noreferrer"
           class="text-sm text-[#06B6D4] hover:text-[#0891B2]">
            View Full Status →
        </a>
    </div>
    <div id="statuspage-widget">
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>
            <span class="text-sm text-gray-600">All systems operational</span>
        </div>
    </div>
    <script>
        (function() {
            var script = document.createElement('script');
            script.src = 'https://{{ $statuspageId }}.statuspage.io/embed/script.js';
            script.async = true;
            document.getElementById('statuspage-widget').appendChild(script);
        })();
    </script>
</div>
@else
<div class="bg-white rounded-lg shadow p-6" {{ $attributes }}>
    <div class="flex items-center space-x-3">
        <span class="w-3 h-3 rounded-full bg-green-400"></span>
        <span class="text-sm text-gray-600">All systems operational</span>
    </div>
</div>
@endif
