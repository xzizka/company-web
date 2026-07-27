@props(['url' => null])

@php
    $calendlyUrl = $url ?? config('integrations.calendly.url', 'https://calendly.com/nexuscore');
@endphp

@if(config('integrations.calendly.enabled', false))
<div class="bg-white rounded-lg shadow p-8 text-center" {{ $attributes }}>
    <div class="mb-6">
        <x-icons.calendar class="w-12 h-12 mx-auto text-[#06B6D4]" />
    </div>
    <h3 class="text-xl font-bold text-gray-900 mb-2">Book a Demo</h3>
    <p class="text-gray-600 mb-6">Schedule a personalized demo with our team to see how NexusCore can help your business.</p>
    <a href="{{ $calendlyUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       class="inline-flex items-center px-6 py-3 bg-[#F97316] text-white font-semibold rounded-lg hover:bg-[#EA580C] transition-colors">
        Schedule a Demo
        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
    </a>
    <p class="text-xs text-gray-400 mt-4">Powered by Calendly</p>
</div>
@endif
