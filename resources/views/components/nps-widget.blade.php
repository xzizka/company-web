@props(['source' => 'website'])

<div x-data="npsWidget()" x-init="init()" class="fixed bottom-4 right-4 z-40" x-show="show" x-transition>
    <div class="bg-white rounded-lg shadow-2xl border border-gray-200 p-6 max-w-xs">
        <button @click="dismiss()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <template x-if="!submitted">
            <div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">How likely are you to recommend us?</h3>
                <p class="text-xs text-gray-500 mb-3">0 = Not at all, 10 = Extremely likely</p>

                <div class="flex gap-1 mb-3">
                    <template x-for="n in 11" :key="n">
                        <button @click="selectedScore = n - 1"
                                :class="selectedScore === (n-1) ? getScoreColor(n-1) : 'bg-gray-100 hover:bg-gray-200'"
                                class="w-8 h-8 rounded text-xs font-medium transition-colors"
                                x-text="n - 1"></button>
                    </template>
                </div>

                <div x-show="selectedScore !== null" x-transition class="space-y-2">
                    <input x-model="feedback" type="text" placeholder="Any additional feedback? (optional)"
                           class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-[#06B6D4] focus:border-[#06B6D4]">
                    <button @click="submit()"
                            :disabled="loading"
                            class="w-full bg-[#06B6D4] text-white py-1.5 px-4 rounded-lg text-sm hover:bg-[#0891B2] transition-colors disabled:opacity-50">
                        <span x-show="!loading">Submit</span>
                        <span x-show="loading">Sending...</span>
                    </button>
                </div>
            </div>
        </template>

        <template x-if="submitted">
            <div class="text-center py-2">
                <p class="text-gray-900 font-semibold text-sm">Thank you for your feedback!</p>
            </div>
        </template>
    </div>
</div>

<script>
function npsWidget() {
    return {
        show: false,
        submitted: false,
        loading: false,
        selectedScore: null,
        feedback: '',

        init() {
            if (localStorage.getItem('nps_dismissed')) return;
            setTimeout(() => { this.show = true; }, 10000);
        },

        getScoreColor(score) {
            if (score >= 9) return 'bg-green-500 text-white';
            if (score >= 7) return 'bg-yellow-400 text-white';
            return 'bg-red-500 text-white';
        },

        dismiss() {
            this.show = false;
            localStorage.setItem('nps_dismissed', 'true');
        },

        async submit() {
            this.loading = true;
            try {
                await fetch('/api/marketing/nps', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        score: this.selectedScore,
                        feedback: this.feedback || null,
                        source: '{{ $source }}',
                    }),
                });
                this.submitted = true;
                setTimeout(() => { this.show = false; }, 3000);
            } catch (e) {
                console.error('NPS submission failed:', e);
            }
            this.loading = false;
        },
    };
}
</script>
