<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | NexusCore Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="w-full max-w-md mx-auto p-8">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-nexus-cyan to-nexus-orange rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span class="font-display font-bold text-2xl text-white">NexusCore</span>
            </a>
            <h1 class="text-2xl font-bold text-white mb-2">Welcome back</h1>
            <p class="text-nexus-navy-300">Sign in to the admin dashboard</p>
        </div>

        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10">
            @if($errors->any())
                <div class="mb-6 px-4 py-3 bg-red-500/10 border border-red-500/20 text-red-300 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-nexus-navy-300 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all"
                        placeholder="admin@nexuscore.io">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-nexus-navy-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 bg-nexus-navy-900/50 border border-nexus-navy-700 rounded-xl text-white placeholder-nexus-navy-400 focus:outline-none focus:border-nexus-cyan focus:ring-2 focus:ring-nexus-cyan/20 transition-all"
                        placeholder="Enter your password">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-nexus-navy-600 bg-nexus-navy-900 text-nexus-cyan focus:ring-nexus-cyan/20">
                        <span class="text-sm text-nexus-navy-300">Remember me</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-nexus-cyan text-nexus-navy-950 font-semibold rounded-xl hover:bg-nexus-cyan-600 transition-all shadow-lg shadow-nexus-cyan/30">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-nexus-navy-400 text-sm mt-8">
            <a href="/" class="hover:text-nexus-cyan transition-colors">&larr; Back to site</a>
        </p>
    </div>
</body>
</html>
