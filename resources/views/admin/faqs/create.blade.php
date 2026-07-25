@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li><a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ route('admin.faqs.index') }}" class="text-gray-500 hover:text-gray-700">FAQs</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Create</span></li>
        </ol>
    </nav>

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Create FAQ</h1>
        <p class="text-gray-600 mt-1">Add a new frequently asked question.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.faqs.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">FAQ Content</h2>
                    <div>
                        <label for="question" class="block text-sm font-medium text-gray-700 mb-1">Question *</label>
                        <input type="text" name="question" id="question" value="{{ old('question') }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="What is your refund policy?">
                    </div>
                    <div>
                        <label for="answer" class="block text-sm font-medium text-gray-700 mb-1">Answer *</label>
                        <textarea name="answer" id="answer" rows="6" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="We offer a 30-day money-back guarantee...">{{ old('answer') }}</textarea>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                            <i class="fas fa-save mr-2"></i>Create FAQ
                        </button>
                        <a href="{{ route('admin.faqs.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">Settings</h2>
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" name="category" id="category" value="{{ old('category') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="General, Pricing, Support...">
                    </div>
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div x-data="{ active: {{ old('is_active', true) ? 'true' : 'false' }} }">
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-medium text-gray-700">Active</span>
                            <input type="hidden" name="is_active" :value="active">
                            <button type="button" @click="active = active === 'true' ? 'false' : 'true'"
                                :class="active === 'true' ? 'bg-indigo-600' : 'bg-gray-300'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                <span :class="active === 'true' ? 'translate-x-6' : 'translate-x-1'"
                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                            </button>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection