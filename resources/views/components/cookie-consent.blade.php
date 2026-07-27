@props(['policyUrl' => '/privacy-policy'])

<div x-data="cookieConsent()" x-init="init()" x-show="show" x-transition
     class="fixed bottom-0 left-0 right-0 z-50 p-4 md:p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-2xl border border-gray-200 p-6">
        <div class="md:flex md:items-start md:justify-between">
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">We value your privacy</h3>
                <p class="text-sm text-gray-600 mb-4">
                    We use cookies to enhance your experience, analyze site traffic, and for marketing purposes.
                    You can customize your cookie preferences below.
                    <a href="{{ $policyUrl }}" class="text-[#06B6D4] hover:underline">Privacy Policy</a>
                </p>

                <div class="flex flex-wrap gap-4 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" checked disabled class="rounded border-gray-300 text-[#06B6D4]">
                        <span class="text-gray-700 font-medium">Necessary</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" x-model="analytics" class="rounded border-gray-300 text-[#06B6D4]">
                        <span class="text-gray-700">Analytics</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" x-model="marketing" class="rounded border-gray-300 text-[#06B6D4]">
                        <span class="text-gray-700">Marketing</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-2 mt-4 md:mt-0 md:ml-6">
                <button @click="rejectAll()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm transition-colors">
                    Reject All
                </button>
                <button @click="savePreferences()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm transition-colors">
                    Save Preferences
                </button>
                <button @click="acceptAll()"
                        class="px-4 py-2 bg-[#06B6D4] text-white rounded-lg hover:bg-[#0891B2] text-sm transition-colors">
                    Accept All
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function cookieConsent() {
    return {
        show: false,
        analytics: true,
        marketing: false,

        init() {
            const consent = this.getConsent();
            if (!consent) {
                this.show = true;
            } else {
                this.applyConsent(consent);
            }
        },

        getConsent() {
            const raw = document.cookie.split('; ').find(c => c.startsWith('cookie_consent='));
            if (raw) {
                try { return JSON.parse(decodeURIComponent(raw.split('=')[1])); } catch (e) { return null; }
            }
            return null;
        },

        acceptAll() {
            this.save({ necessary: true, analytics: true, marketing: true });
        },

        rejectAll() {
            this.save({ necessary: true, analytics: false, marketing: false });
        },

        savePreferences() {
            this.save({ necessary: true, analytics: this.analytics, marketing: this.marketing });
        },

        save(consent) {
            document.cookie = `cookie_consent=${JSON.stringify(consent)}; path=/; max-age=${60*24*365}`;
            this.applyConsent(consent);
            this.show = false;
        },

        applyConsent(consent) {
            window.cookieConsent = consent;
            if (consent.analytics) {
                window.dispatchEvent(new Event('consent:analytics'));
            }
            if (consent.marketing) {
                window.dispatchEvent(new Event('consent:marketing'));
            }
        },
    };
}
</script>
