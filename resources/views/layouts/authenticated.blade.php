@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <nav class="glass sticky top-0 z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between">

                <!-- Logo -->
                <a href="/dashboard" class="flex items-center gap-2">
                    <img src="{{ asset('assets/logo.png') }}" alt="TeleCare Logo" class="w-8 h-8 rounded-lg object-cover" />
                    <span class="font-display text-xl font-700 gradient-text">TeleCare</span>
                </a>

                <!-- Nav Links (desktop) -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/monitoring"
                        class="nav-link text-sm font-medium {{ request()->is('monitoring*') ? 'active' : '' }}">Monitoring</a>
                    <a href="/consultation"
                        class="nav-link text-sm font-medium {{ request()->is('consultation*') ? 'active' : '' }}">Consultation</a>
                    <a href="/mental-health"
                        class="nav-link text-sm font-medium {{ request()->is('mental-health*') ? 'active' : '' }}">Mental
                        Health</a>
                    <a href="/medicine-store"
                        class="nav-link text-sm font-medium {{ request()->is('medicine-store*') ? 'active' : '' }}">Medicine
                        Store</a>
                    <a href="/device"
                        class="nav-link text-sm font-medium {{ request()->is('device*') ? 'active' : '' }}">Device</a>
                    <a href="{{ route('chat.index') }}"
                        class="nav-link text-sm font-medium {{ request()->routeIs('chat.*') ? 'active' : '' }}">Messages</a>

                    @if(auth()->user()?->isAdmin())
                        <div class="relative group">
                            <button
                                class="nav-link text-sm font-medium flex items-center gap-1 {{ request()->is('admin*') ? 'active' : '' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Admin
                                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div
                                class="absolute top-full left-0 mt-2 w-48 glass rounded-xl border border-white/10 shadow-xl py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <a href="{{ route('admin.doctors.index') }}"
                                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors {{ request()->is('admin/doctors*') ? 'text-secondary' : '' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Manage Doctors
                                </a>
                                <a href="{{ route('admin.medicines.index') }}"
                                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors {{ request()->is('admin/medicines*') ? 'text-secondary' : '' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                    Manage Medicines
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">

                    <!-- Theme Toggle -->
                    <button onclick="toggleTheme()" class="theme-toggle" title="Toggle theme"
                        aria-label="Toggle light/dark mode">
                        <!-- Sun (shown in light mode) -->
                        <svg class="icon-sun w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14A7 7 0 0012 5z" />
                        </svg>
                        <!-- Moon (shown in dark mode) -->
                        <svg class="icon-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- Bell -->
                    <button
                        class="relative w-9 h-9 rounded-xl glass-light flex items-center justify-center text-gray-400 hover:text-secondary transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-accent-pink rounded-full pulse-dot"></span>
                    </button>

                    <!-- Profile -->
                    <a href="/profile"
                        class="w-9 h-9 rounded-xl glass-light flex items-center justify-center text-gray-400 hover:text-secondary transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>

                    <!-- Mobile Menu Toggle (hamburger) -->
                    <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                        class="md:hidden w-9 h-9 rounded-xl glass-light flex items-center justify-center text-gray-400 hover:text-secondary transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Sign Out -->
                    <form method="POST" action="/logout" class="hidden md:block">
                        @csrf
                        <button type="submit"
                            class="btn-primary text-white text-sm font-medium font-display px-4 py-2 rounded-xl">
                            <span class="relative z-10">Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div id="mobileMenu" class="hidden md:hidden mt-4 pt-4 border-t border-white/5 flex flex-col gap-3">
                <a href="/monitoring"
                    class="nav-link text-sm font-medium py-1 {{ request()->is('monitoring*') ? 'active' : '' }}">Monitoring</a>
                <a href="/consultation"
                    class="nav-link text-sm font-medium py-1 {{ request()->is('consultation*') ? 'active' : '' }}">Consultation</a>
                <a href="/mental-health"
                    class="nav-link text-sm font-medium py-1 {{ request()->is('mental-health*') ? 'active' : '' }}">Mental
                    Health</a>
                <a href="/medicine-store"
                    class="nav-link text-sm font-medium py-1 {{ request()->is('medicine-store*') ? 'active' : '' }}">Medicine
                    Store</a>
                <a href="/device"
                    class="nav-link text-sm font-medium py-1 {{ request()->is('device*') ? 'active' : '' }}">Device</a>
                <a href="{{ route('chat.index') }}"
                    class="nav-link text-sm font-medium py-1 {{ request()->routeIs('chat.*') ? 'active' : '' }}">Messages</a>

                @if(auth()->user()?->isAdmin())
                    <div class="border-t border-white/5 pt-3 mt-1 flex flex-col gap-1">
                        <p class="text-xs text-gray-500 uppercase tracking-widest px-1 mb-1">Admin</p>
                        <a href="{{ route('admin.doctors.index') }}"
                            class="nav-link text-sm font-medium py-1 {{ request()->is('admin/doctors*') ? 'active' : '' }}">
                            👨‍⚕️ Manage Doctors
                        </a>
                        <a href="{{ route('admin.medicines.index') }}"
                            class="nav-link text-sm font-medium py-1 {{ request()->is('admin/medicines*') ? 'active' : '' }}">
                            💊 Manage Medicines
                        </a>
                    </div>
                @endif

                <form method="POST" action="/logout" class="mt-2">
                    @csrf
                    <button type="submit"
                        class="btn-primary w-full text-white text-sm font-medium font-display px-4 py-2.5 rounded-xl">
                        <span class="relative z-10">Sign Out</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8">
            @yield('page-content')
        </main>
    </div>
@endsection