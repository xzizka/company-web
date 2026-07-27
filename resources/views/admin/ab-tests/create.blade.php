@extends('layouts.admin')
@section('title', 'Create A/B Test')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Create A/B Test</h1>
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('admin.ab-tests.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6" x-data="abTestForm()">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Test Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]" placeholder="e.g., Homepage Hero CTA Test">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Variants *</label>
            <template x-for="(variant, index) in variants" :key="index">
                <div class="flex gap-2 mb-2">
                    <input :name="'variants['+index+'][name]'" x-model="variant.name" type="text" placeholder="Variant name" required class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <input :name="'variants['+index+'][content]'" x-model="variant.content" type="text" placeholder="Content/URL (optional)" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <button type="button" @click="variants.splice(index, 1)" x-show="variants.length > 2" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                </div>
            </template>
            <button type="button" @click="variants.push({name: '', content: ''})" class="text-sm text-[#06B6D4] hover:text-[#0891B2]">+ Add Variant</button>
        </div>
        <div>
            <label for="traffic_percentage" class="block text-sm font-medium text-gray-700 mb-1">Traffic Percentage</label>
            <input type="number" name="traffic_percentage" id="traffic_percentage" value="{{ old('traffic_percentage', 100) }}" min="1" max="100" class="w-32 border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
            <span class="text-sm text-gray-500 ml-2">% of visitors to include in test</span>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.ab-tests.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Create Test</button>
        </div>
    </form>
</div>
<script>
function abTestForm() { return { variants: [{name: 'Control', content: ''}, {name: 'Variant B', content: ''}] }; }
</script>
@endsection
