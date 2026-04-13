@extends('layouts.authenticated')

@section('title', 'User Profile')

@section('page-content')
<div class="max-w-2xl mx-auto space-y-6 scroll-fade">

    <h1 class="font-display text-3xl font-700 text-white">User <span class="gradient-text">Profile</span></h1>

    <!-- Profile Header -->
    <div class="glass rounded-2xl p-8 flex flex-col items-center text-center">
        <!-- Avatar -->
        <div class="relative mb-5">
            <div class="w-28 h-28 rounded-2xl bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center shadow-xl shadow-primary/30">
                <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <button class="absolute -bottom-2 -right-2 w-8 h-8 rounded-xl bg-primary flex items-center justify-center shadow-lg shadow-primary/40 hover:bg-secondary transition-colors">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
            </button>
        </div>

        <h2 class="font-display text-2xl font-700 text-white mb-1">{{ auth()->user()->name ?? 'Username' }}</h2>
        <p class="text-gray-500 text-sm">{{ auth()->user()->email ?? 'user@telecare.app' }}</p>

        <div class="flex items-center gap-6 mt-6 pt-6 border-t border-white/5 w-full justify-center">
            <div class="text-center">
                <p class="font-display text-xl font-700 gradient-text">12</p>
                <p class="text-xs text-gray-500 mt-0.5">Consultations</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="font-display text-xl font-700 gradient-text">1</p>
                <p class="text-xs text-gray-500 mt-0.5">Devices</p>
            </div>
            <div class="w-px h-8 bg-white/10"></div>
            <div class="text-center">
                <p class="font-display text-xl font-700 gradient-text">30d</p>
                <p class="text-xs text-gray-500 mt-0.5">Member Since</p>
            </div>
        </div>
    </div>

    <!-- Profile Options -->
    <div class="glass rounded-2xl overflow-hidden stagger">

        @php
        $options = [
            ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'label' => 'Manage Account', 'desc' => 'Update your personal information', 'color' => 'text-secondary bg-secondary/10', 'href' => '/profile/account'],
            ['icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'label' => 'Notification', 'desc' => 'Manage alerts & reminders', 'color' => 'text-accent-pink bg-accent-pink/10', 'href' => '/profile/notifications'],
            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Privacy and security', 'desc' => 'Password, 2FA, and data settings', 'color' => 'text-accent-amber bg-accent-amber/10', 'href' => '/profile/security'],
        ];
        @endphp

        @foreach($options as $i => $option)
        <a href="{{ $option['href'] }}"
            class="flex items-center justify-between px-6 py-5 hover:bg-white/3 transition-colors group {{ $i < count($options) - 1 ? 'border-b border-white/5' : '' }}">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl {{ $option['color'] }} flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $option['icon'] }}" />
                    </svg>
                </div>
                <div>
                    <p class="text-white font-medium text-sm">{{ $option['label'] }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">{{ $option['desc'] }}</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-gray-600 group-hover:text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
        @endforeach
    </div>

    <!-- Danger Zone -->
    <div class="glass rounded-2xl overflow-hidden border border-accent-red/20">
        <div class="px-6 py-4 border-b border-accent-red/10">
            <p class="text-xs font-medium text-accent-red/70 uppercase tracking-wider">Danger Zone</p>
        </div>
        <div class="px-6 py-5 flex items-center justify-between">
            <div>
                <p class="text-white font-medium text-sm">Delete Account</p>
                <p class="text-gray-500 text-xs mt-0.5">Permanently remove your account and all data</p>
            </div>
            <button class="px-4 py-2 rounded-xl border border-accent-red/30 text-accent-red text-sm hover:bg-accent-red/10 transition-colors font-medium">
                Delete
            </button>
        </div>
    </div>
</div>
@endsection