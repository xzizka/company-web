@props([
    'name' => 'content',
    'value' => '',
    'label' => 'Content',
])

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.umd.min.js"></script>

<div class="mb-4">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
    <input id="{{ $name }}" type="hidden" name="{{ $name }}" value="{{ $value }}">
    <trix-editor input="{{ $name }}" class="trix-content rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white min-h-[300px] px-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-transparent"></trix-editor>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
