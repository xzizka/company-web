@extends('layouts.app')
@section('title', 'Two-Factor Verification')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-nexus-navy-950 px-4">
    <div class="max-w-md w-full bg-white dark:bg-nexus-navy-900 rounded-2xl p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-nexus-navy-950 dark:text-white mb-2">Two-Factor Authentication</h1>
        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 mb-6">Enter the 6-digit code from your authenticator app.</p>

        <form action="{{ route('2fa.verify') }}" method="POST">
            @csrf
            <div class="mb-4">
                <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-nexus-navy-600 bg-white dark:bg-nexus-navy-800 text-nexus-navy-900 dark:text-white text-center text-2xl font-mono tracking-widest focus:ring-2 focus:ring-nexus-cyan focus:border-transparent"
                    placeholder="000000" autofocus>
                @error('code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full px-4 py-3 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-lg hover:bg-nexus-cyan-600 transition-colors">
                Verify
            </button>
        </form>
    </div>
</div>
@endsection
