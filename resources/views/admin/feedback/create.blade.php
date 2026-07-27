@extends('layouts.admin')
@section('title', 'Create Survey')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Create Feedback Survey</h1>
    <form action="{{ route('admin.feedback.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6" x-data="surveyForm()">
        @csrf
        <div><label class="block text-sm font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
        <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></textarea></div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Questions *</label>
            <template x-for="(q, i) in questions" :key="i">
                <div class="flex gap-2 mb-2">
                    <input :name="'questions['+i+'][text]'" x-model="q.text" type="text" placeholder="Question text" required class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <select :name="'questions['+i+'][type]'" x-model="q.type" class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                        <option value="nps">NPS (0-10)</option>
                        <option value="star">Star Rating</option>
                        <option value="text">Text</option>
                        <option value="choice">Choice</option>
                    </select>
                    <button type="button" @click="questions.splice(i, 1)" x-show="questions.length > 1" class="text-red-500 text-sm">X</button>
                </div>
            </template>
            <button type="button" @click="questions.push({text: '', type: 'nps'})" class="text-sm text-[#06B6D4] hover:text-[#0891B2]">+ Add Question</button>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <option value="nps">NPS</option><option value="satisfaction">Satisfaction</option><option value="custom">Custom</option>
                </select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Starts At</label><input type="datetime-local" name="starts_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Ends At</label><input type="datetime-local" name="ends_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#06B6D4] focus:border-[#06B6D4]"></div>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.feedback.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2]">Create Survey</button>
        </div>
    </form>
</div>
<script>function surveyForm() { return { questions: [{text: 'How would you rate your experience?', type: 'nps'}] }; }</script>
@endsection
