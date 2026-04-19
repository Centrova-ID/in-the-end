@extends('layouts.app')

@section('title', 'Term of Services — In The End')

@section('content')
<main class="min-h-screen" style="background: linear-gradient(to bottom, #050e07, #0d1f10);">
    <div class="mx-auto max-w-3xl px-4 py-16">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 text-sm text-emerald-400 hover:text-emerald-300 transition-colors mb-8">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Home
        </a>

        <h1 class="font-cinzel text-3xl sm:text-4xl font-bold text-emerald-200 mb-8">Term of Services</h1>

        <div class="prose prose-invert prose-emerald max-w-none space-y-6 text-gray-300 font-rajdhani text-base leading-relaxed">
            <h2 class="font-cinzel text-xl text-emerald-300">1. Acceptance of Terms</h2>
            <p>By accessing or using the In The End pre-registration platform, you agree to be bound by these Terms of Service. If you do not agree, you may not access or use the platform.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">2. Pre-Registration</h2>
            <p>Pre-registration grants you early access consideration for the alpha test phase. It does not guarantee access and is subject to availability. Ether Creative Indonesia reserves the right to modify or cancel pre-registration at any time.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">3. User Data</h2>
            <p>We collect your name, email address, and selected package information solely for the purpose of managing pre-registration. Your data will not be sold to third parties and will be handled in accordance with our Privacy Policy.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">4. Payments</h2>
            <p>Payments are processed through Xsolla. All transactions are subject to Xsolla's terms of service and refund policies. Ether Creative Indonesia is not responsible for payment processing issues handled by Xsolla.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">5. Alpha Test Access</h2>
            <p>Alpha test access is provided "as is." The game is in an early development stage and may contain bugs, incomplete features, and performance issues. Content and features are subject to change without notice.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">6. Limitation of Liability</h2>
            <p>Ether Creative Indonesia shall not be liable for any indirect, incidental, special, or consequential damages arising from the use of or inability to use the platform or the game.</p>

            <h2 class="font-cinzel text-xl text-emerald-300">7. Changes to Terms</h2>
            <p>We reserve the right to update these Terms of Service at any time. Continued use of the platform after changes constitutes acceptance of the revised terms.</p>
        </div>
    </div>
</main>
@endsection
