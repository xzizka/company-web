@extends('layouts.app')
@section('title', 'Recovery Codes')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-nexus-navy-950 px-4">
    <div class="max-w-md w-full bg-white dark:bg-nexus-navy-900 rounded-2xl p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-nexus-navy-950 dark:text-white mb-2">Recovery Codes</h1>
        <p class="text-nexus-navy-500 dark:text-nexus-navy-300 mb-6">Save these recovery codes in a safe place. Each code can only be used once.</p>

        <div class="bg-gray-50 dark:bg-nexus-navy-800 rounded-lg p-4 mb-6">
            <div class="grid grid-cols-2 gap-2">
                @foreach($recoveryCodes as $code)
                    <code class="text-sm font-mono text-nexus-navy-900 dark:text-white text-center py-1">{{ $code }}</code>
                @endforeach
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-3 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-lg hover:bg-nexus-cyan-600 transition-colors">
            Continue to Dashboard
        </a>
    </div>
</div>
@endsection
