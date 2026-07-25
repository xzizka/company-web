@extends('layouts.app')

@section('content')
<section class="py-16 lg:py-24 pt-24 lg:pt-32">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-3xl sm:text-4xl font-bold text-nexus-navy-950 mb-2">Terms of Service</h1>
        <p class="text-nexus-navy-400 text-sm mb-8">Last updated: January 15, 2025</p>

        <div class="prose prose-nexus max-w-none text-nexus-navy-600 text-sm leading-relaxed space-y-6">
            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">1. Agreement to Terms</h2>
                <p>By accessing or using the services provided by NexusCore Technologies Ltd. ("NexusCore", "we", "our", or "us"), including our website, platform, APIs, and related services (collectively, the "Services"), you agree to be bound by these Terms of Service ("Terms"). If you are using the Services on behalf of an organization, you represent that you have authority to bind that organization to these Terms.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">2. Account Registration</h2>
                <p>To access certain features of the Services, you must create an account. You agree to:</p>
                <ul class="list-disc pl-6 space-y-1">
                    <li>Provide accurate, current, and complete information during registration</li>
                    <li>Maintain the security and confidentiality of your account credentials</li>
                    <li>Promptly update your account information if it changes</li>
                    <li>Accept responsibility for all activities that occur under your account</li>
                    <li>Notify us immediately of any unauthorized use of your account</li>
                </ul>
                <p>You must be at least 16 years of age to create an account and use the Services.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">3. Acceptable Use</h2>
                <p>You agree not to use the Services to:</p>
                <ul class="list-disc pl-6 space-y-1">
                    <li>Violate any applicable laws, regulations, or third-party rights</li>
                    <li>Transmit malware, viruses, or other harmful code</li>
                    <li>Attempt to gain unauthorized access to any part of the Services or other users' accounts</li>
                    <li>Interfere with or disrupt the integrity or performance of the Services</li>
                    <li>Reverse engineer, decompile, or disassemble any software underlying the Services</li>
                    <li>Use the Services to build a competing product or service</li>
                    <li>Exceed applicable rate limits or usage quotas without authorization</li>
                    <li>Resell or redistribute the Services without our written consent</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">4. Payment and Billing</h2>
                <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2">4.1 Pricing</h3>
                <p>Current pricing for the Services is available on our pricing page. We reserve the right to modify pricing at any time with 30 days' notice. Price changes will apply at the start of your next billing cycle.</p>

                <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2 mt-4">4.2 Billing</h3>
                <p>For usage-based plans, you will be billed monthly based on actual resource consumption. For subscription plans, you will be billed in advance on a monthly or annual basis, depending on your selected plan. All payments are processed securely through Stripe.</p>

                <h3 class="font-display text-lg font-semibold text-nexus-navy-950 mb-2 mt-4">4.3 Refunds</h3>
                <p>We offer a 30-day money-back guarantee for new subscriptions. After 30 days, payments are non-refundable. If you cancel your subscription, you will continue to have access to the Services until the end of your current billing period.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">5. Intellectual Property</h2>
                <p>The Services, including all software, content, trademarks, and intellectual property, are owned by NexusCore Technologies Ltd. and are protected by copyright, trademark, and other intellectual property laws. You are granted a limited, non-exclusive, non-transferable license to use the Services in accordance with these Terms.</p>
                <p>You retain ownership of any data, models, or content you upload to or create using the Services ("Your Content"). You grant NexusCore a limited license to process Your Content solely for the purpose of providing the Services to you.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">6. Service Level Agreement</h2>
                <p>NexusCore commits to the following service levels based on your plan:</p>
                <ul class="list-disc pl-6 space-y-1">
                    <li><strong>Professional Plan:</strong> 99.9% monthly uptime SLA</li>
                    <li><strong>Business Plan:</strong> 99.95% monthly uptime SLA</li>
                    <li><strong>Enterprise Plan:</strong> 99.99% monthly uptime SLA (custom)</li>
                </ul>
                <p>If we fail to meet the applicable SLA, you may be eligible for service credits as described in the SLA documentation provided with your plan.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">7. Data Processing</h2>
                <p>We process your data in accordance with our Privacy Policy and, where applicable, our Data Processing Agreement (DPA). For Enterprise customers, a custom DPA can be executed upon request. We comply with GDPR, and all data processing occurs within EU-adequate jurisdictions unless otherwise specified.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">8. Limitation of Liability</h2>
                <p>TO THE MAXIMUM EXTENT PERMITTED BY LAW, NEXUSCORE SHALL NOT BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, INCLUDING BUT NOT LIMITED TO LOSS OF PROFITS, DATA, OR BUSINESS OPPORTUNITIES, ARISING FROM YOUR USE OF THE SERVICES.</p>
                <p>Our total aggregate liability for any claims arising from or related to the Services shall not exceed the amount you paid us in the twelve (12) months immediately preceding the event giving rise to the liability.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">9. Termination</h2>
                <p>Either party may terminate this agreement at any time. You may cancel your account through the dashboard or by contacting support. We may suspend or terminate your access to the Services if you violate these Terms or if we are required to do so by law.</p>
                <p>Upon termination, your right to use the Services ceases immediately. We will provide a 30-day grace period to export your data after termination for non-violation cases.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">10. Governing Law</h2>
                <p>These Terms are governed by and construed in accordance with the laws of Ireland. Any disputes arising under these Terms shall be subject to the exclusive jurisdiction of the courts of Dublin, Ireland. If you are a consumer in the European Union, you may also benefit from the mandatory protections of the law of the country where you are habitually resident.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">11. Changes to Terms</h2>
                <p>We reserve the right to modify these Terms at any time. We will provide notice of material changes by posting the updated Terms on our website and, where appropriate, by email. Your continued use of the Services after such changes constitutes your acceptance of the new Terms.</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold text-nexus-navy-950 mb-3">12. Contact Information</h2>
                <p>For questions about these Terms, please contact:</p>
                <ul class="list-disc pl-6 space-y-1">
                    <li>Email: legal@nexuscore.io</li>
                    <li>Address: NexusCore Technologies Ltd., One George's Quay, Dublin 2, D02 H525, Ireland</li>
                    <li>Phone: +353 1 234 5678</li>
                </ul>
            </section>
        </div>
    </div>
</section>
@endsection
