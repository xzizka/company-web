@extends('layouts.admin')
@section('title', 'Edit A/B Test')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Edit: {{ $test->name }}</h1>
    <form action="{{ route('admin.ab-tests.update', $test) }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6" x-data="abTestForm(@js($test->variants))">
        @csrf @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Test Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $test->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('description', $test->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Variants *</label>
            <template x-for="(variant, index) in variants" :key="index">
                <div class="flex gap-2 mb-2">
                    <input :name="'variants['+index+'][name]'" x-model="variant.name" type="text" required class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <input :name="'variants['+index+'][content]'" x-model="variant.content" type="text" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <button type="button" @click="variants.splice(index, 1)" x-show="variants.length > 2" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                </div>
            </template>
            <button type="button" @click="variants.push({name: '', content: ''})" class="text-sm text-[#06B6D4] hover:text-[#0891B2]">+ Add Variant</button>
        </div>
        <div>
            <label for="traffic_percentage" class="block text-sm font-medium text-gray-700 mb-1">Traffic Percentage</label>
            <input type="number" name="traffic_percentage" value="{{ old('traffic_percentage', $test->traffic_percentage) }}" min="1" max="100" class="w-32 border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                @foreach(['draft' => 'Draft', 'active' => 'Active', 'paused' => 'Paused', 'completed' => 'Completed'] as $val => $label)
                    <option value="{{ $val }}" {{ $test->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.ab-tests.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Update Test</button>
        </div>
    </form>
</div>
<script>
function abTestForm(existing) { return { variants: existing || [{name: 'Control', content: ''}, {name: 'Variant B', content: ''}] }; }
</script>
@endsection
