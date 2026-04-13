@extends('layouts.app')

@section('title', 'Welcome')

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

<div class="min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <span class="font-display text-xl font-700 gradient-text">TeleCare</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="/login"
                    class="text-gray-400 hover:text-secondary text-sm font-medium transition-colors px-4 py-2 rounded-xl">
                    Sign In
                </a>
                <a href="/register"
                    class="btn-primary text-white text-sm font-medium font-display px-5 py-2.5 rounded-xl relative z-10">
                    <span class="relative z-10">Get Started</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="flex-1 flex flex-col items-center justify-center text-center px-6 py-20 relative overflow-hidden">
        <!-- Decorative blobs -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-accent-pink/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-4xl scroll-fade">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 glass-light px-4 py-2 rounded-full mb-8">
                <span class="w-2 h-2 rounded-full bg-green-400 pulse-dot"></span>
                <span class="text-xs text-gray-400 font-medium">Real-time health monitoring, now live</span>
            </div>

            <h1 class="font-display text-5xl md:text-7xl font-800 text-white mb-6 leading-tight">
                Your health,<br><span class="gradient-text">monitored smarter</span>
            </h1>

            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                TeleCare connects your wearable device, top doctors, and AI-powered insights — all in one seamless platform.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/register" class="btn-primary text-white font-display font-600 px-8 py-4 rounded-2xl text-base relative z-10 w-full sm:w-auto">
                    <span class="relative z-10">Start for Free</span>
                </a>
                <a href="/login"
                    class="glass-light text-gray-400 hover:text-white px-8 py-4 rounded-2xl text-base font-medium transition-colors w-full sm:w-auto text-center">
                    Sign In →
                </a>
            </div>
        </div>
    </section>

    <!-- Feature Cards -->
    <section class="max-w-7xl mx-auto w-full px-6 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger">

            <!-- Monitoring -->
            <div class="glass rounded-2xl p-6 card-hover">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary/30 to-primary/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="font-display font-700 text-white text-lg mb-2">Live Monitoring</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Real-time HRV, sleep quality, and stress tracking streamed from your Synawatch device.</p>
            </div>

            <!-- Consultation -->
            <div class="glass rounded-2xl p-6 card-hover">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-pink/30 to-accent-pink/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3 class="font-display font-700 text-white text-lg mb-2">Doctor Consultation</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Connect instantly with 500+ certified specialists across all medical fields, available 24/7.</p>
            </div>

            <!-- AI Insights -->
            <div class="glass rounded-2xl p-6 card-hover">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-amber/30 to-accent-amber/10 flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="font-display font-700 text-white text-lg mb-2">AI Health Insights</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Get personalized AI summaries of your health trends and actionable recommendations.</p>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="mt-16 glass rounded-2xl p-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="font-display text-4xl font-800 gradient-text">500+</p>
                    <p class="text-gray-500 text-sm mt-2">Certified Doctors</p>
                </div>
                <div>
                    <p class="font-display text-4xl font-800 gradient-text">98%</p>
                    <p class="text-gray-500 text-sm mt-2">Patient Satisfaction</p>
                </div>
                <div>
                    <p class="font-display text-4xl font-800 gradient-text">24/7</p>
                    <p class="text-gray-500 text-sm mt-2">Support Available</p>
                </div>
                <div>
                    <p class="font-display text-4xl font-800 gradient-text">10k+</p>
                    <p class="text-gray-500 text-sm mt-2">Active Users</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-6 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <span class="font-display text-sm font-700 gradient-text">TeleCare</span>
            </div>
            <p class="text-gray-600 text-xs">© {{ date('Y') }} TeleCare. All rights reserved.</p>
        </div>
    </footer>
</div>
@endsection