@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li><a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Site Settings</span></li>
        </ol>
    </nav>

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Site Settings</h1>
        <p class="text-gray-600 mt-1">Configure your website settings.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-6">
            @php
                $groupedSettings = $settings->groupBy('group');
            @endphp

            @foreach($groupedSettings as $group => $groupSettings)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $group)) }}</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @foreach($groupSettings as $setting)
                            <div>
                                @if($setting->type === 'boolean')
                                    <div x-data="{ val: {{ old("settings.{$setting->key}", $setting->value) ? 'true' : 'false' }} }">
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <span class="text-sm font-medium text-gray-700">{{ $setting->label ?? $setting->key }}</span>
                                            <input type="hidden" name="settings[{{ $setting->key }}]" :value="val">
                                            <button type="button" @click="val = val === 'true' ? 'false' : 'true'"
                                                :class="val === 'true' ? 'bg-indigo-600' : 'bg-gray-300'"
                                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                                <span :class="val === 'true' ? 'translate-x-6' : 'translate-x-1'"
                                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                                            </button>
                                        </label>
                                    </div>
                                @elseif($setting->type === 'textarea')
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="{{ $setting->description ?? '' }}">{{ old("settings.{$setting->key}", $setting->value) }}</textarea>
                                @elseif($setting->type === 'file')
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <input type="url" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                        value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="https://example.com/image.jpg">
                                    @if($setting->value)
                                        <p class="mt-1 text-xs text-gray-500">Current: {{ $setting->value }}</p>
                                    @endif
                                @elseif($setting->type === 'select')
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach($setting->options ?? [] as $option)
                                            <option value="{{ $option }}" {{ old("settings.{$setting->key}", $setting->value) == $option ? 'selected' : '' }}>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <input type="text" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                        value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="{{ $setting->description ?? '' }}">
                                @endif
                                @if($setting->description && $setting->type !== 'file')
                                    <p class="mt-1 text-xs text-gray-500">{{ $setting->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                    <i class="fas fa-save mr-2"></i>Save Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection