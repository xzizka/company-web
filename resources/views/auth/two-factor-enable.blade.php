@extends('layouts.app')
@section('title', 'Enable Two-Factor Authentication')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-nexus-navy-950 px-4">
    <div class="max-w-md w-full bg-white dark:bg-nexus-navy-900 rounded-2xl p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-nexus-navy-950 dark:text-white mb-2">Enable 2FA</h1>
        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 mb-6">Scan this QR code with your authenticator app, or enter the secret key manually.</p>

        <div class="text-center mb-6">
            <div class="bg-white p-4 rounded-xl inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($qrUrl) }}" alt="QR Code for 2FA" width="180" height="180">
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-nexus-navy-800 rounded-lg p-4 mb-6">
            <p class="text-xs text-nexus-navy-400 mb-1">Manual entry key:</p>
            <code class="text-sm font-mono text-nexus-navy-900 dark:text-white break-all">{{ $secret }}</code>
        </div>

        <form action="{{ route('2fa.enable') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-nexus-navy-700 dark:text-nexus-navy-300 mb-1">Verification Code</label>
                <input type="text" id="code" name="code" maxlength="6" pattern="[0-9]{6}" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-nexus-navy-600 bg-white dark:bg-nexus-navy-800 text-nexus-navy-900 dark:text-white text-center text-2xl font-mono tracking-widest focus:ring-2 focus:ring-nexus-cyan focus:border-transparent"
                    placeholder="000000" autofocus>
                @error('code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full px-4 py-3 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-lg hover:bg-nexus-cyan-600 transition-colors">
                Enable Two-Factor Authentication
            </button>
        </form>
    </div>
</div>
@endsection
