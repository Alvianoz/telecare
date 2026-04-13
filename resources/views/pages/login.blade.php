@extends('layouts.app')

@section('title', 'Sign In')

@section('content')

{{-- Floating Theme Toggle --}}
<button onclick="toggleTheme()" class="theme-toggle theme-toggle-float" title="Toggle theme" aria-label="Toggle light/dark mode">
    <svg class="icon-sun w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14A7 7 0 0012 5z" />
    </svg>
    <svg class="icon-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
    </svg>
</button>

<div class="min-h-screen flex">

    <!-- Left Panel – Form -->
    <div class="w-full md:w-5/12 flex flex-col justify-center px-10 md:px-16 lg:px-24 relative z-10">

        <!-- Decorative blur -->
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-primary/20 rounded-full blur-3xl pointer-events-none auth-blur-1"></div>
        <div class="absolute -bottom-32 -right-10 w-64 h-64 bg-accent-pink/10 rounded-full blur-3xl pointer-events-none auth-blur-2"></div>

        <div class="relative scroll-fade">
            <!-- Brand -->
            <div class="flex items-center gap-2 mb-10">
                <img src="{{ asset('assets/logo.png') }}" alt="TeleCare Logo" class="w-10 h-10 rounded-xl object-cover shadow-lg shadow-primary/30" />
                <span class="font-display text-2xl font-800 gradient-text">TeleCare</span>
            </div>

            <h1 class="font-display text-4xl font-800 text-white mb-2">Welcome back</h1>
            <p class="text-gray-400 text-sm mb-10">Let's keep your physical and mental health.</p>

            <!-- Error Messages -->
            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-accent-red/10 border border-accent-red/30 text-accent-red text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <!-- Form -->
            <form method="POST" action="/login" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        class="input-field w-full px-4 py-3.5 rounded-xl text-sm"
                    />
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-medium text-secondary tracking-wider uppercase">Password</label>
                        <a href="/forgot-password" class="text-xs text-gray-500 hover:text-secondary transition-colors">Forgot password?</a>
                    </div>
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="input-field w-full px-4 py-3.5 rounded-xl text-sm"
                    />
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white font-display font-600 text-sm tracking-wide relative z-10">
                        Sign In
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-gray-500">
                Don't have an account?
                <a href="/register" class="text-secondary hover:text-primary transition-colors font-medium ml-1">Sign Up</a>
            </p>
        </div>
    </div>

    <!-- Right Panel – Visual -->
    <div class="hidden md:flex flex-1 relative overflow-hidden">
        <!-- Gradient background -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary/30 via-secondary/20 to-accent-pink/20"></div>
        <div class="absolute inset-0"
            style="background: radial-gradient(ellipse at 30% 40%, rgba(139,92,246,0.4) 0%, transparent 60%),
                             radial-gradient(ellipse at 70% 70%, rgba(244,114,182,0.3) 0%, transparent 50%)">
        </div>

        <!-- Grid lines overlay -->
        <div class="absolute inset-0 opacity-10"
            style="background-image: linear-gradient(rgba(139,92,246,0.5) 1px, transparent 1px),
                                     linear-gradient(90deg, rgba(139,92,246,0.5) 1px, transparent 1px);
                   background-size: 50px 50px;">
        </div>

        <!-- Floating card – Heart Rate -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 glass rounded-2xl p-5 shadow-2xl"
            style="animation: float 4s ease-in-out infinite;">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Heart Rate</p>
                    <p class="text-white font-display font-700 text-lg">80 <span class="text-xs text-gray-400">bpm</span></p>
                </div>
            </div>
            <div class="flex items-end gap-1 h-8">
                @foreach([40, 65, 45, 75, 55, 80, 60, 85, 50, 70] as $h)
                <div class="flex-1 chart-bar" style="height: {{ $h }}%; animation-delay: {{ $loop->index * 0.05 }}s"></div>
                @endforeach
            </div>
        </div>

        <!-- Floating card – Sleep -->
        <div class="absolute bottom-1/4 left-1/3 w-52 glass rounded-2xl p-4 shadow-2xl"
            style="animation: float 4s ease-in-out 1s infinite;">
            <p class="text-xs text-gray-400 mb-1">Sleep Quality</p>
            <p class="text-white font-display font-700 text-2xl">78%</p>
            <div class="mt-2 h-2 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-primary to-accent-pink rounded-full" style="width: 78%"></div>
            </div>
        </div>

        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50%       { transform: translateY(-12px); }
            }
        </style>
    </div>
</div>
@endsection