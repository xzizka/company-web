@extends('layouts.app')

@section('content')
<x-hero
    badge="Contact"
    title="Get In <span class='gradient-text'>Touch</span>"
    description="Have a question, need a demo, or want to discuss your infrastructure needs? We would love to hear from you."
/>

<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
            <div class="lg:col-span-3" x-data="{ submitted: false, submitting: false }">
                <h2 class="font-display text-2xl font-bold text-nexus-navy-950 mb-6">Send Us a Message</h2>

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6" x-submit="submitting = true; setTimeout(() => { submitted = true; submitting = false; }, 1500)" @submit.prevent="submitting = true; setTimeout(() => { submitted = true; submitting = false; }, 1500)">
                    @csrf

                    <div x-show="!submitted">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-nexus-navy-700 mb-2">Full Name *</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" placeholder="Your full name">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-nexus-navy-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all" placeholder="your@company.com">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="subject" class="block text-sm font-medium text-nexus-navy-700 mb-2">Subject *</label>
                            <select id="subject" name="subject" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all">
                                <option value="">Select a topic</option>
                                <option value="demo">Request a Demo</option>
                                <option value="sales">Sales Inquiry</option>
                                <option value="support">Technical Support</option>
                                <option value="partnership">Partnership</option>
                                <option value="careers">Careers</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-nexus-navy-700 mb-2">Message *</label>
                            <textarea id="message" name="message" rows="6" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-nexus-navy-950 placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all resize-none" placeholder="Tell us about your project or question..."></textarea>
                        </div>

                        <button type="submit" :disabled="submitting" class="inline-flex items-center px-8 py-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/20 hover:shadow-xl hover:shadow-nexus-cyan/30 disabled:opacity-50">
                            <span x-show="!submitting">Send Message</span>
                            <span x-show="submitting" x-cloak>Sending...</span>
                            <svg x-show="!submitting" class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </div>

                    <div x-show="submitted" x-cloak class="text-center py-12">
                        <div class="w-16 h-16 rounded-full bg-nexus-cyan/10 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-2xl font-bold text-nexus-navy-950 mb-2">Message Sent!</h3>
                        <p class="text-nexus-navy-500">Thank you for reaching out. We will get back to you within 24 hours.</p>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-2">
                <h2 class="font-display text-2xl font-bold text-nexus-navy-950 mb-6">Company Info</h2>

                <div class="space-y-6 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">Address</h4>
                            <p class="text-nexus-navy-500 text-sm">NexusCore Technologies Ltd.<br>One George's Quay<br>Dublin 2, D02 H525<br>Ireland</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">Phone</h4>
                            <p class="text-nexus-navy-500 text-sm">+353 1 234 5678<br>Mon - Fri, 9:00 - 18:00 IST</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">Email</h4>
                            <p class="text-nexus-navy-500 text-sm">hello@nexuscore.io<br>support@nexuscore.io</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-nexus-cyan/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-nexus-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-display font-semibold text-nexus-navy-950 mb-1">Business Hours</h4>
                            <p class="text-nexus-navy-500 text-sm">Monday - Friday: 9:00 AM - 6:00 PM IST<br>Saturday - Sunday: Closed<br>24/7 support for Enterprise plans</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-nexus-navy-950 p-6 relative overflow-hidden mb-8">
                    <div class="absolute inset-0 mesh-gradient opacity-30"></div>
                    <div class="relative text-center">
                        <div class="aspect-[16/9] bg-nexus-navy-900/50 rounded-xl border border-nexus-navy-800 flex items-center justify-center mb-4">
                            <svg class="w-12 h-12 text-nexus-navy-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-nexus-navy-400 text-sm">One George's Quay, Dublin 2</p>
                    </div>
                </div>

                <div>
                    <h4 class="font-display font-semibold text-nexus-navy-950 mb-3">Follow Us</h4>
                    <div class="flex gap-3">
                        <a href="https://linkedin.com/company/nexuscore" class="w-10 h-10 rounded-lg bg-nexus-navy-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="LinkedIn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="https://twitter.com/nexuscore" class="w-10 h-10 rounded-lg bg-nexus-navy-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://github.com/nexuscore" class="w-10 h-10 rounded-lg bg-nexus-navy-100 flex items-center justify-center text-nexus-navy-500 hover:bg-nexus-cyan/10 hover:text-nexus-cyan transition-colors" aria-label="GitHub">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
