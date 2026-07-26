@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li><a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ route('admin.case-studies.index') }}" class="text-gray-500 hover:text-gray-700">Case Studies</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Edit: {{ $caseStudy->title }}</span></li>
        </ol>
    </nav>

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Case Study</h1>
        <p class="text-gray-600 mt-1">Update "{{ $caseStudy->title }}"</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.case-studies.update', $caseStudy) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">Case Study Information</h2>
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $caseStudy->title) }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            x-data="{ slug: '{{ old('slug', $caseStudy->slug) }}' }"
                            @input="slug = $el.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); document.getElementById('slug').value = slug;">
                    </div>
                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $caseStudy->slug) }}" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono text-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="client_name" class="block text-sm font-medium text-gray-700 mb-1">Client Name *</label>
                            <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $caseStudy->client_name) }}" required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="industry" class="block text-sm font-medium text-gray-700 mb-1">Industry</label>
                            <input type="text" name="industry" id="industry" value="{{ old('industry', $caseStudy->industry) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                        <textarea name="excerpt" id="excerpt" rows="2"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('excerpt', $caseStudy->excerpt) }}</textarea>
                    </div>
                    <div>
                        <label for="challenge" class="block text-sm font-medium text-gray-700 mb-1">Challenge</label>
                        <textarea name="challenge" id="challenge" rows="4"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('challenge', $caseStudy->challenge) }}</textarea>
                    </div>
                    <div>
                        <label for="solution" class="block text-sm font-medium text-gray-700 mb-1">Solution</label>
                        <textarea name="solution" id="solution" rows="4"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('solution', $caseStudy->solution) }}</textarea>
                    </div>
                    <div>
                        <label for="results" class="block text-sm font-medium text-gray-700 mb-1">Results</label>
                        <textarea name="results" id="results" rows="4"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('results', $caseStudy->results) }}</textarea>
                    </div>
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Full Content</label>
                        <textarea name="content" id="content" rows="10"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono text-sm">{{ old('content', $caseStudy->content) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">Settings</h2>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label for="client_logo" class="block text-sm font-medium text-gray-700 mb-1">Client Logo</label>
                            @if($caseStudy->client_logo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $caseStudy->client_logo) }}" alt="Current logo" class="h-12 object-contain">
                                    <p class="text-xs text-gray-500 mt-1">Current logo. Upload new to replace.</p>
                                </div>
                            @endif
                            <input type="file" name="client_logo" id="client_logo" accept="image/*"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div>
                            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                            @if($caseStudy->featured_image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $caseStudy->featured_image) }}" alt="Current image" class="w-32 h-20 object-cover rounded-lg border">
                                    <p class="text-xs text-gray-500 mt-1">Current image. Upload new to replace.</p>
                                </div>
                            @endif
                            <input type="file" name="featured_image" id="featured_image" accept="image/*"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div>
                            <label for="project_url" class="block text-sm font-medium text-gray-700 mb-1">Project URL</label>
                            <input type="url" name="project_url" id="project_url" value="{{ old('project_url', $caseStudy->project_url) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="testimonial" class="block text-sm font-medium text-gray-700 mb-1">Client Testimonial</label>
                            <textarea name="testimonial" id="testimonial" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('testimonial', $caseStudy->testimonial) }}</textarea>
                        </div>
                    </div>
                    <div x-data="{ published: {{ old('is_published', $caseStudy->is_published) ? 'true' : 'false' }} }">
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="text-sm font-medium text-gray-700">Published</span>
                            <input type="hidden" name="is_published" :value="published">
                            <button type="button" @click="published = published === 'true' ? 'false' : 'true'"
                                :class="published === 'true' ? 'bg-indigo-600' : 'bg-gray-300'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                <span :class="published === 'true' ? 'translate-x-6' : 'translate-x-1'"
                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                            </button>
                        </label>
                    </div>
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $caseStudy->sort_order) }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                        <i class="fas fa-save mr-2"></i>Update Case Study
                    </button>
                    <a href="{{ route('admin.case-studies.index') }}" class="block text-center text-gray-600 hover:text-gray-800 text-sm mt-3">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection