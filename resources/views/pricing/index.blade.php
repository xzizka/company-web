@extends('layouts.app')

@section('content')
<x-hero
    badge="Pricing"
    title="Simple, <span class='gradient-text'>Transparent Pricing</span>"
    description="Start free and scale as you grow. No hidden fees, no surprises. Pay only for what you use."
    primary-text="Start Free Trial"
    primary-href="{{ route('contact.index') }}"
/>

<section class="py-16 lg:py-24" x-data="{ annual: true }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="inline-flex items-center bg-gray-100 rounded-xl p-1">
                <button @click="annual = true" :class="annual ? 'bg-white shadow-sm text-nexus-navy-950' : 'text-nexus-navy-500'" class="px-4 sm:px-6 py-2.5 min-h-[44px] rounded-lg text-sm font-semibold transition-all">Annual <span class="text-nexus-cyan ml-1 hidden sm:inline">Save 20%</span><span class="text-nexus-cyan ml-1 sm:hidden">-20%</span></button>
                <button @click="annual = false" :class="!annual ? 'bg-white shadow-sm text-nexus-navy-950' : 'text-nexus-navy-500'" class="px-4 sm:px-6 py-2.5 min-h-[44px] rounded-lg text-sm font-semibold transition-all">Monthly</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            <div x-show="annual" x-cloak>
                <x-pricing-card
                    name="Starter"
                    :price="49"
                    description="Perfect for individuals and small teams getting started with AI."
                    :features="[
                        '4 GPU-hours/month (A100)',
                        '1 concurrent job',
                        '5GB model storage',
                        'Community support',
                        'Basic monitoring',
                        'API access',
                    ]"
                    cta="Start Free"
                    cta-href="{{ route('contact.index') }}"
                />
            </div>
            <div x-show="!annual" x-cloak>
                <x-pricing-card
                    name="Starter"
                    :price="59"
                    description="Perfect for individuals and small teams getting started with AI."
                    :features="[
                        '4 GPU-hours/month (A100)',
                        '1 concurrent job',
                        '5GB model storage',
                        'Community support',
                        'Basic monitoring',
                        'API access',
                    ]"
                    cta="Start Free"
                    cta-href="{{ route('contact.index') }}"
                />
            </div>

            <div x-show="annual" x-cloak>
                <x-pricing-card
                    name="Professional"
                    :price="299"
                    description="For growing teams building production AI applications."
                    :features="[
                        '50 GPU-hours/month (A100/H100)',
                        '5 concurrent jobs',
                        '100GB model storage',
                        'Priority email support',
                        'Advanced monitoring & alerts',
                        'Custom domains',
                        'Team collaboration (5 seats)',
                        'SSO integration',
                    ]"
                    cta="Start Free Trial"
                    cta-href="{{ route('contact.index') }}"
                    :highlighted="true"
                />
            </div>
            <div x-show="!annual" x-cloak>
                <x-pricing-card
                    name="Professional"
                    :price="379"
                    description="For growing teams building production AI applications."
                    :features="[
                        '50 GPU-hours/month (A100/H100)',
                        '5 concurrent jobs',
                        '100GB model storage',
                        'Priority email support',
                        'Advanced monitoring & alerts',
                        'Custom domains',
                        'Team collaboration (5 seats)',
                        'SSO integration',
                    ]"
                    cta="Start Free Trial"
                    cta-href="{{ route('contact.index') }}"
                    :highlighted="true"
                />
            </div>

            <div x-show="annual" x-cloak>
                <x-pricing-card
                    name="Business"
                    :price="899"
                    description="For teams that need advanced features and dedicated support."
                    :features="[
                        '200 GPU-hours/month (A100/H100)',
                        '20 concurrent jobs',
                        '500GB model storage',
                        'Dedicated account manager',
                        'Custom SLA (99.95%+)',
                        'Advanced RBAC & audit logs',
                        'Unlimited team seats',
                        'Phone & video support',
                    ]"
                    cta="Contact Sales"
                    cta-href="{{ route('contact.index') }}"
                />
            </div>
            <div x-show="!annual" x-cloak>
                <x-pricing-card
                    name="Business"
                    :price="1129"
                    description="For teams that need advanced features and dedicated support."
                    :features="[
                        '200 GPU-hours/month (A100/H100)',
                        '20 concurrent jobs',
                        '500GB model storage',
                        'Dedicated account manager',
                        'Custom SLA (99.95%+)',
                        'Advanced RBAC & audit logs',
                        'Unlimited team seats',
                        'Phone & video support',
                    ]"
                    cta="Contact Sales"
                    cta-href="{{ route('contact.index') }}"
                />
            </div>

            <x-pricing-card
                name="Enterprise"
                :price="'Custom'"
                period=""
                description="For organizations with advanced security, compliance, and scale requirements."
                :features="[
                    'Unlimited GPU-hours',
                    'Unlimited concurrent jobs',
                    'Unlimited storage',
                    '24/7 premium support',
                    'Custom SLA (99.99%)',
                    'Dedicated infrastructure',
                    'On-premise deployment option',
                    'SOC2 & HIPAA compliance',
                    'Custom integrations',
                    'Invoice billing',
                ]"
                cta="Talk to Sales"
                cta-href="{{ route('contact.index') }}"
            />
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="Compare Plans"
            title="Feature Comparison"
            description="A detailed look at what's included in each plan."
        />

        <div class="mt-16 overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-4 px-6 font-display font-semibold text-nexus-navy-950">Feature</th>
                        <th class="text-center py-4 px-6 font-display font-semibold text-nexus-navy-950">Starter</th>
                        <th class="text-center py-4 px-6 font-display font-semibold text-nexus-cyan">Professional</th>
                        <th class="text-center py-4 px-6 font-display font-semibold text-nexus-navy-950">Business</th>
                        <th class="text-center py-4 px-6 font-display font-semibold text-nexus-navy-950">Enterprise</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach([
                        ['feature' => 'GPU-hours/month', 'starter' => '4', 'pro' => '50', 'business' => '200', 'enterprise' => 'Unlimited'],
                        ['feature' => 'Concurrent jobs', 'starter' => '1', 'pro' => '5', 'business' => '20', 'enterprise' => 'Unlimited'],
                        ['feature' => 'Model storage', 'starter' => '5GB', 'pro' => '100GB', 'business' => '500GB', 'enterprise' => 'Unlimited'],
                        ['feature' => 'Team seats', 'starter' => '1', 'pro' => '5', 'business' => 'Unlimited', 'enterprise' => 'Unlimited'],
                        ['feature' => 'Edge locations', 'starter' => '—', 'pro' => '50+', 'business' => '100+', 'enterprise' => '200+'],
                        ['feature' => 'API rate limit', 'starter' => '100/min', 'pro' => '1,000/min', 'business' => '10,000/min', 'enterprise' => 'Custom'],
                        ['feature' => 'Monitoring', 'starter' => 'Basic', 'pro' => 'Advanced', 'business' => 'Advanced + Alerts', 'enterprise' => 'Custom dashboards'],
                        ['feature' => 'Support', 'starter' => 'Community', 'pro' => 'Priority email', 'business' => 'Phone & video', 'enterprise' => '24/7 premium'],
                        ['feature' => 'SLA', 'starter' => '—', 'pro' => '99.9%', 'business' => '99.95%', 'enterprise' => '99.99%'],
                        ['feature' => 'SSO / SAML', 'starter' => '—', 'pro' => '✓', 'business' => '✓', 'enterprise' => '✓'],
                        ['feature' => 'Audit logs', 'starter' => '—', 'pro' => '—', 'business' => '✓', 'enterprise' => '✓'],
                        ['feature' => 'Custom SLA', 'starter' => '—', 'pro' => '—', 'business' => '—', 'enterprise' => '✓'],
                    ] as $row)
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50">
                            <td class="py-4 px-6 text-nexus-navy-700 font-medium">{{ $row['feature'] }}</td>
                            <td class="py-4 px-6 text-center text-nexus-navy-500">{{ $row['starter'] }}</td>
                            <td class="py-4 px-6 text-center text-nexus-cyan font-medium">{{ $row['pro'] }}</td>
                            <td class="py-4 px-6 text-center text-nexus-navy-500">{{ $row['business'] }}</td>
                            <td class="py-4 px-6 text-center text-nexus-navy-500">{{ $row['enterprise'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header
            badge="FAQ"
            title="Pricing Questions"
            description="Common questions about our pricing plans."
        />

        <div class="mt-12 space-y-0">
            @foreach([
                ['question' => 'Can I switch plans at any time?', 'answer' => 'Yes, you can upgrade or downgrade your plan at any time. When upgrading, you will be billed the prorated difference immediately. When downgrading, the change takes effect at the start of your next billing cycle.'],
                ['question' => 'What happens if I exceed my GPU-hour limit?', 'answer' => 'You will receive notifications at 80% and 95% usage. If you exceed your limit, additional GPU-hours are billed at the overage rate for your plan. Starter plans are billed at $3.50/hr overage, Professional at $2.99/hr, and Business at $2.49/hr.'],
                ['question' => 'Do you offer discounts for startups?', 'answer' => 'Yes, we offer a startup program with up to 50% off for the first year for companies with less than $5M in funding. Apply through our contact form with your company details.'],
                ['question' => 'Is there a free trial?', 'answer' => 'All plans include a 14-day free trial with full access to your selected plan features. No credit card is required to start. You can upgrade to a paid plan at any time during or after the trial.'],
                ['question' => 'What payment methods do you accept?', 'answer' => 'We accept all major credit cards (Visa, Mastercard, American Express), as well as wire transfers and invoice billing for Enterprise plans. All payments are processed securely through Stripe.'],
                ['question' => 'Can I get a refund?', 'answer' => 'We offer a 30-day money-back guarantee on all plans. If you are not satisfied within the first 30 days, contact us for a full refund. No questions asked.'],
            ] as $faq)
                <x-faq-item question="{{ $faq['question'] }}">
                    {{ $faq['answer'] }}
                </x-faq-item>
            @endforeach
        </div>
    </div>
</section>

<x-cta-section
    title="Ready to Get Started?"
    description="Start your 14-day free trial today. No credit card required."
    button-text="Start Free Trial"
    button-href="{{ route('contact.index') }}"
    secondary-text="Talk to Sales"
    secondary-href="{{ route('contact.index') }}"
/>
@endsection
