@extends('layouts.app')

@section('title', 'Sign Up')

@section('content')

    {{-- Floating Theme Toggle --}}
    <button onclick="toggleTheme()" class="theme-toggle theme-toggle-float" title="Toggle theme"
        aria-label="Toggle light/dark mode">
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
            <div
                class="absolute -top-32 -left-32 w-80 h-80 bg-primary/20 rounded-full blur-3xl pointer-events-none auth-blur-1">
            </div>
            <div
                class="absolute -bottom-32 -right-10 w-64 h-64 bg-accent-pink/10 rounded-full blur-3xl pointer-events-none auth-blur-2">
            </div>

            <div class="relative scroll-fade">
                <div class="flex items-center gap-2 mb-10">
                    <img src="{{ asset('assets/logo.png') }}" alt="TeleCare Logo" class="w-10 h-10 rounded-xl object-cover shadow-lg shadow-primary/30" />
                    <span class="font-display text-2xl font-800 gradient-text">TeleCare</span>
                </div>

                <h1 class="font-display text-4xl font-800 text-white mb-2">Create account</h1>
                <p class="text-gray-400 text-sm mb-10">Let's keep your physical and mental health.</p>

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-accent-red/10 border border-accent-red/30 text-accent-red text-sm">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="/register" class="space-y-4">
                    @csrf

                    <div>
                        <label
                            class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="johndoe" required
                            class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required
                            class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
                    </div>

                    <div>
                        <label
                            class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Confirm
                            Password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required
                            class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="btn-primary w-full py-3.5 rounded-xl text-white font-display font-600 text-sm tracking-wide relative z-10">
                            Sign Up
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-sm text-gray-500">
                    Already have an account?
                    <a href="/login" class="text-secondary hover:text-primary transition-colors font-medium ml-1">Sign
                        In</a>
                </p>
            </div>
        </div>

        <!-- Right Panel – Visual -->
        <div class="hidden md:flex flex-1 relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/30 via-secondary/20 to-accent-pink/20"></div>
            <div class="absolute inset-0" style="background: radial-gradient(ellipse at 30% 40%, rgba(139,92,246,0.4) 0%, transparent 60%),
                                 radial-gradient(ellipse at 70% 70%, rgba(244,114,182,0.3) 0%, transparent 50%)">
            </div>
            <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(139,92,246,0.5) 1px, transparent 1px),
                                         linear-gradient(90deg, rgba(139,92,246,0.5) 1px, transparent 1px);
                       background-size: 50px 50px;">
            </div>

            <div class="relative z-10 text-center p-10">
                <div
                    class="w-24 h-24 mx-auto mb-8 rounded-3xl bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center shadow-2xl shadow-primary/30">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h2 class="font-display text-3xl font-700 text-white mb-4">Your health,<br>our priority.</h2>
                <p class="text-gray-400 text-sm max-w-xs mx-auto leading-relaxed">Monitor vitals, consult doctors, and
                    manage your wellness – all in one platform.</p>

                <div class="mt-10 flex justify-center gap-8">
                    <div class="text-center">
                        <p class="font-display text-2xl font-700 gradient-text">98%</p>
                        <p class="text-xs text-gray-500 mt-1">Satisfaction</p>
                    </div>
                    <div class="w-px bg-white/10"></div>
                    <div class="text-center">
                        <p class="font-display text-2xl font-700 gradient-text">500+</p>
                        <p class="text-xs text-gray-500 mt-1">Doctors</p>
                    </div>
                    <div class="w-px bg-white/10"></div>
                    <div class="text-center">
                        <p class="font-display text-2xl font-700 gradient-text">24/7</p>
                        <p class="text-xs text-gray-500 mt-1">Support</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection