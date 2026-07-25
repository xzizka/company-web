@extends('layouts.app')

@section('content')
<x-hero
    badge="FAQ"
    title="Frequently Asked <span class='gradient-text'>Questions</span>"
    description="Find answers to common questions about NexusCore's platform, services, pricing, and company."
/>

<section class="py-16 lg:py-24" x-data="{ activeCategory: 'General' }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            @foreach(['General', 'Platform & Products', 'Pricing & Billing', 'Security & Compliance', 'Technical'] as $cat)
                <button @click="activeCategory = '{{ $cat }}'" :class="activeCategory === '{{ $cat }}' ? 'bg-nexus-cyan text-nexus-navy-950' : 'bg-white text-nexus-navy-600 border border-gray-200 hover:border-nexus-cyan/30'" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div x-show="activeCategory === 'General'" x-transition>
            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-6">General</h3>
            <div class="space-y-0 mb-12">
                @foreach([
                    ['question' => 'What is NexusCore Technologies?', 'answer' => 'NexusCore Technologies is a Dublin-based cloud infrastructure company that provides enterprise-grade AI and machine learning infrastructure. Our platform enables companies to deploy, scale, and manage AI workloads with auto-scaling GPU clusters, model serving, and ML pipeline tools.'],
                    ['question' => 'Where is NexusCore headquartered?', 'answer' => 'We are headquartered in Dublin, Ireland, with data center operations across Europe, North America, and Asia-Pacific. Our team of 120+ engineers, product specialists, and operations staff work from our Dublin office and remotely across Europe.'],
                    ['question' => 'Who are your typical customers?', 'answer' => 'Our customers range from fast-growing AI startups to Fortune 500 enterprises across financial services, healthcare, technology, retail, and manufacturing. Any company building or deploying AI/ML models at scale can benefit from NexusCore.'],
                    ['question' => 'How do I get started with NexusCore?', 'answer' => 'Getting started is simple: sign up for a free 14-day trial on our pricing page, no credit card required. You can immediately provision GPU clusters and start deploying models. Our onboarding team is available to help with setup and migration.'],
                ] as $faq)
                    <x-faq-item question="{{ $faq['question'] }}">
                        {{ $faq['answer'] }}
                    </x-faq-item>
                @endforeach
            </div>
        </div>

        <div x-show="activeCategory === 'Platform & Products'" x-transition>
            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-6">Platform & Products</h3>
            <div class="space-y-0 mb-12">
                @foreach([
                    ['question' => 'What GPU types do you support?', 'answer' => 'We support NVIDIA A100 (40GB and 80GB), H100 (80GB), and L40S GPUs. All GPU types are available on-demand with auto-scaling capabilities. We regularly add support for new GPU architectures as they become available.'],
                    ['question' => 'What is the maximum cluster size?', 'answer' => 'Our platform supports clusters from a single GPU up to 1,024 GPUs for a single training job. For larger workloads, we can design custom multi-cluster configurations with our Enterprise plan.'],
                    ['question' => 'Do you support frameworks like PyTorch and TensorFlow?', 'answer' => 'Yes, we support all major ML frameworks including PyTorch, TensorFlow, JAX, and Hugging Face Transformers. Our platform provides pre-built containers with optimized configurations for each framework.'],
                    ['question' => 'What is NexusCore Serve?', 'answer' => 'NexusCore Serve is our model inference product that deploys ML models to production with automatic scaling, A/B testing, canary deployments, and sub-50ms global latency across 200+ edge locations worldwide.'],
                ] as $faq)
                    <x-faq-item question="{{ $faq['question'] }}">
                        {{ $faq['answer'] }}
                    </x-faq-item>
                @endforeach
            </div>
        </div>

        <div x-show="activeCategory === 'Pricing & Billing'" x-transition>
            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-6">Pricing & Billing</h3>
            <div class="space-y-0 mb-12">
                @foreach([
                    ['question' => 'How does billing work?', 'answer' => 'NexusCore uses usage-based billing for compute resources. You are billed based on actual GPU-hours consumed, with no upfront commitments. Monthly plans are available for predictable costs, and annual plans offer a 20% discount.'],
                    ['question' => 'Is there a free trial?', 'answer' => 'Yes, all plans include a 14-day free trial with full access to your selected plan features. No credit card is required to start. You can upgrade to a paid plan at any time during or after the trial.'],
                    ['question' => 'Do you offer startup discounts?', 'answer' => 'Yes, we offer a startup program with up to 50% off for the first year for companies with less than $5M in total funding. Apply through our contact form with your company details and funding information.'],
                    ['question' => 'Can I get a custom enterprise quote?', 'answer' => 'Absolutely. Our Enterprise plan is fully customized based on your infrastructure needs, SLA requirements, and support level. Contact our sales team for a tailored proposal.'],
                ] as $faq)
                    <x-faq-item question="{{ $faq['question'] }}">
                        {{ $faq['answer'] }}
                    </x-faq-item>
                @endforeach
            </div>
        </div>

        <div x-show="activeCategory === 'Security & Compliance'" x-transition>
            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-6">Security & Compliance</h3>
            <div class="space-y-0 mb-12">
                @foreach([
                    ['question' => 'What security certifications do you have?', 'answer' => 'NexusCore is SOC2 Type II certified and undergoes annual third-party security audits. Enterprise customers can also access our HIPAA compliance package for healthcare workloads.'],
                    ['question' => 'How is data encrypted?', 'answer' => 'All data is encrypted at rest using AES-256 and in transit using TLS 1.3. Enterprise customers can manage their own encryption keys through our BYOK (Bring Your Own Key) feature.'],
                    ['question' => 'Do you offer dedicated infrastructure?', 'answer' => 'Yes, our Enterprise plan includes options for dedicated GPU clusters, isolated VPCs, and bare-metal deployments for customers requiring maximum isolation and performance guarantees.'],
                ] as $faq)
                    <x-faq-item question="{{ $faq['question'] }}">
                        {{ $faq['answer'] }}
                    </x-faq-item>
                @endforeach
            </div>
        </div>

        <div x-show="activeCategory === 'Technical'" x-transition>
            <h3 class="font-display text-xl font-semibold text-nexus-navy-950 mb-6">Technical</h3>
            <div class="space-y-0 mb-12">
                @foreach([
                    ['question' => 'What programming languages and SDKs do you support?', 'answer' => 'We provide official SDKs for Python, Go, and JavaScript/TypeScript. Our REST API can be used with any HTTP client. We also provide CLI tools for terminal-based workflows and Terraform providers for infrastructure-as-code.'],
                    ['question' => 'What is the API rate limit?', 'answer' => 'API rate limits vary by plan: Starter (100 requests/minute), Professional (1,000 requests/minute), Business (10,000 requests/minute), and Enterprise (custom limits). All plans include generous burst allowances.'],
                    ['question' => 'Do you support Kubernetes?', 'answer' => 'Yes, we offer managed Kubernetes clusters as part of our Cloud Platform product. You can deploy containerized ML workloads using standard Kubernetes tooling with our optimized GPU node pools.'],
                ] as $faq)
                    <x-faq-item question="{{ $faq['question'] }}">
                        {{ $faq['answer'] }}
                    </x-faq-item>
                @endforeach
            </div>
        </div>
    </div>
</section>

<x-cta-section
    title="Still Have Questions?"
    description="Our team is happy to answer any questions you have about NexusCore."
    button-text="Contact Us"
    button-href="{{ route('contact.index') }}"
    secondary-text="View Pricing"
    secondary-href="{{ route('pricing.index') }}"
/>
@endsection
