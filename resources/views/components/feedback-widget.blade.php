@props(['surveys' => null])

@php
    $activeSurveys = $surveys ?? \App\Models\FeedbackSurvey::active()->get();
@endphp

@if($activeSurveys->count())
<div x-data="feedbackWidget()" x-init="init()" class="fixed bottom-20 left-4 z-40" x-show="show" x-transition>
    <div class="bg-white rounded-lg shadow-2xl border border-gray-200 p-6 max-w-sm">
        <button @click="show = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <template x-if="!submitted">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2" x-text="survey.title"></h3>
                <p class="text-sm text-gray-600 mb-4" x-text="survey.description"></p>

                <div class="space-y-3">
                    <template x-for="(question, qi) in survey.questions" :key="qi">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" x-text="question.text"></label>
                            <template x-if="question.type === 'nps'">
                                <div class="flex gap-1">
                                    <template x-for="n in 11" :key="n">
                                        <button @click="answers[qi] = n - 1"
                                                :class="answers[qi] === (n-1) ? 'bg-[#06B6D4] text-white' : 'bg-gray-100 hover:bg-gray-200'"
                                                class="w-8 h-8 rounded text-xs font-medium transition-colors"
                                                x-text="n - 1"></button>
                                    </template>
                                </div>
                            </template>
                            <template x-if="question.type === 'star'">
                                <div class="flex gap-1">
                                    <template x-for="s in 5" :key="s">
                                        <button @click="answers[qi] = s"
                                                :class="s <= (answers[qi] || 0) ? 'text-yellow-400' : 'text-gray-300'"
                                                class="text-2xl transition-colors">&#9733;</button>
                                    </template>
                                </div>
                            </template>
                            <template x-if="question.type === 'text'">
                                <textarea x-model="answers[qi]" rows="2"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]"
                                          placeholder="Your answer..."></textarea>
                            </template>
                        </div>
                    </template>
                </div>

                <button @click="submit()"
                        :disabled="loading"
                        class="mt-4 w-full bg-[#06B6D4] text-white py-2 px-4 rounded-lg hover:bg-[#0891B2] transition-colors disabled:opacity-50">
                    <span x-show="!loading">Submit Feedback</span>
                    <span x-show="loading">Submitting...</span>
                </button>
            </div>
        </template>

        <template x-if="submitted">
            <div class="text-center py-4">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-gray-900 font-semibold">Thank you!</p>
                <p class="text-sm text-gray-500">Your feedback helps us improve.</p>
            </div>
        </template>
    </div>
</div>

<script>
function feedbackWidget() {
    return {
        show: false,
        submitted: false,
        loading: false,
        survey: null,
        answers: {},

        init() {
            if (localStorage.getItem('feedback_dismissed')) return;
            this.survey = @json($activeSurveys->first());
            setTimeout(() => { this.show = true; }, 5000);
        },

        async submit() {
            this.loading = true;
            try {
                await fetch('/api/marketing/feedback', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        survey_id: this.survey.id,
                        answers: this.answers,
                        score: this.answers[0] || null,
                    }),
                });
                this.submitted = true;
                setTimeout(() => { this.show = false; }, 3000);
            } catch (e) {
                console.error('Feedback submission failed:', e);
            }
            this.loading = false;
        },
    };
}
</script>
@endif
