@extends('layouts.authenticated')

@section('title', 'Mental Health')

@section('page-content')
    <div class="space-y-8 scroll-fade">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-700 text-white">Mental <span class="gradient-text">Health</span></h1>
                <p class="text-gray-500 text-sm mt-1">Track your emotional wellbeing and get insights</p>
            </div>
            <div class="flex items-center gap-2 glass-light px-4 py-2 rounded-xl self-start">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-xs text-gray-400">Last assessed: <span class="text-secondary font-medium">3 days
                        ago</span></span>
            </div>
        </div>

        <!-- Wellbeing Score Banner -->
        <div class="glass rounded-2xl p-6 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute top-0 right-0 w-64 h-full opacity-20 pointer-events-none"
                style="background: radial-gradient(ellipse at 100% 50%, rgba(139,92,246,0.6) 0%, transparent 70%)"></div>
            <div class="absolute bottom-0 left-1/2 w-48 h-48 opacity-10 pointer-events-none"
                style="background: radial-gradient(circle, rgba(244,114,182,0.8) 0%, transparent 70%)"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-6">
                <!-- Score ring -->
                <div class="relative flex-shrink-0">
                    <svg class="w-28 h-28 -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="rgba(139,92,246,0.15)"
                            stroke-width="8" />
                        <circle cx="50" cy="50" r="40" fill="none" stroke="url(#scoreGrad)"
                            stroke-width="8" stroke-linecap="round" stroke-dasharray="251.2" stroke-dashoffset="75"
                            style="transition: stroke-dashoffset 1.2s ease" />
                        <defs>
                            <linearGradient id="scoreGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#8B5CF6" />
                                <stop offset="100%" stop-color="#F472B6" />
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="font-display text-2xl font-800 text-white">70</span>
                        <span class="text-xs text-gray-500">/ 100</span>
                    </div>
                </div>

                <div class="flex-1 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-1">
                        <span class="text-xs font-medium text-secondary bg-secondary/10 px-3 py-1 rounded-full">Good</span>
                        <span class="text-xs text-gray-500">Wellbeing Score</span>
                    </div>
                    <h2 class="font-display text-xl font-700 text-white mt-1">You're doing fairly well</h2>
                    <p class="text-gray-500 text-sm mt-1 leading-relaxed max-w-md">
                        Your recent responses suggest stable emotional health. Keep monitoring regularly to spot any changes
                        early.
                    </p>
                    <div class="flex flex-wrap gap-3 mt-4 justify-center md:justify-start">
                        <div class="glass-light rounded-xl px-3 py-2 text-center">
                            <p class="text-xs text-gray-500">Mood</p>
                            <p class="font-display text-base font-700 text-white">Stable</p>
                        </div>
                        <div class="glass-light rounded-xl px-3 py-2 text-center">
                            <p class="text-xs text-gray-500">Streak</p>
                            <p class="font-display text-base font-700 gradient-text">7 days</p>
                        </div>
                        <div class="glass-light rounded-xl px-3 py-2 text-center">
                            <p class="text-xs text-gray-500">Assessments</p>
                            <p class="font-display text-base font-700 text-white">4 total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assessment Cards -->
        <section>
            <h2 class="font-display text-lg font-600 text-gray-300 mb-4">Mental Health Assessments</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 stagger">

                <!-- PHQ-9 Depression -->
                <div class="glass rounded-2xl p-6 card-hover group cursor-pointer relative overflow-hidden"
                    onclick="window.location.href='/mental-health/depression-scale'">
                    <div class="absolute top-0 right-0 w-32 h-32 opacity-10 pointer-events-none"
                        style="background: radial-gradient(circle, #8B5CF6 0%, transparent 70%)"></div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/30 to-secondary/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs text-gray-500 mb-0.5 font-medium tracking-wider uppercase">PHQ-9</p>
                                    <h3 class="font-display font-700 text-white text-lg">Depression Scale</h3>
                                </div>
                                <svg class="w-5 h-5 text-gray-600 group-hover:text-secondary transition-colors group-hover:translate-x-1 transform duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                9-question clinical screening tool for detecting and measuring severity of depression
                                symptoms.
                            </p>
                            <div class="flex items-center gap-3 mt-4">
                                <span class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    9 questions
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    ~3 min
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-green-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                    Last: 3 days ago
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-500">Last Score</span>
                            <span class="text-xs text-secondary font-medium">4 / 9 — Minimal</span>
                        </div>
                        <div class="h-1.5 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-primary to-secondary"
                                style="width: 45%">
                            </div>
                        </div>
                    </div>
                    <button onclick="event.stopPropagation(); window.location.href='/mental-health/depression-scale'"
                        class="btn-primary w-full mt-4 py-2.5 rounded-xl text-white text-sm font-medium relative z-10">
                        Start Assessment
                    </button>
                </div>


                <!-- PHQ-9 Depression -->
                <div class="glass rounded-2xl p-6 card-hover group cursor-pointer relative overflow-hidden"
                    onclick="window.location.href='/mental-health/depression-scale'">
                    <div class="absolute top-0 right-0 w-32 h-32 opacity-10 pointer-events-none"
                        style="background: radial-gradient(circle, #8B5CF6 0%, transparent 70%)"></div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/30 to-secondary/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-secondary" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-xs text-gray-500 mb-0.5 font-medium tracking-wider uppercase">UCLA</p>
                                    <h3 class="font-display font-700 text-white text-lg">Loneliness Scale</h3>
                                </div>
                                <svg class="w-7 h-7 text-accent-pink" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V7a4 4 0 014-4h8a4 4 0 014 4v7c0 2.21-3.582 4-8 4z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                19-item UCLA Loneliness Scale to measure perceived social isolation and loneliness.
                            </p>
                            <div class="flex items-center gap-3 mt-4">
                                <span class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    19 questions
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    ~15 min
                                </span>
                                <span class="flex items-center gap-1.5 text-xs text-green-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                    Last: 2 days ago
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-500">Last Score</span>
                            <span class="text-xs text-secondary font-medium">6 / 19 — Minimal</span>
                        </div>
                        <div class="h-1.5 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-primary to-secondary"
                                style="width: 27%">
                            </div>
                        </div>
                    </div>
                    <button onclick="event.stopPropagation(); window.location.href='/mental-health/loneliness-scale'"
                        class="btn-primary w-full mt-4 py-2.5 rounded-xl text-white text-sm font-medium relative z-10">
                        Start Assessment
                    </button>
                </div>
            </div>
        </section>

        <!-- Score History Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- PHQ-9 History -->
            <section class="glass rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-display font-600 text-white">PHQ-9 Score History</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Depression score over time — lower is better</p>
                    </div>
                    <select
                        class="bg-transparent border border-white/10 text-xs text-gray-400 rounded-lg px-2 py-1 focus:outline-none input-field">
                        <option>Last 4 assessments</option>
                        <option>All time</option>
                    </select>
                </div>

                @php
                    $maxPhq = 27;
                @endphp

                <div class="flex items-end gap-6 h-36 px-2">
                    @foreach ($scoreHistory as $i => $entry)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <span
                                class="text-xs font-display font-700 {{ $entry['score'] >= 15 ? 'text-accent-red' : ($entry['score'] >= 10 ? 'text-accent-amber' : ($entry['score'] >= 5 ? 'text-secondary' : 'text-green-400')) }}">
                                {{ $entry['score'] }}
                            </span>
                            <div class="w-full rounded-t-lg chart-bar"
                                style="height: {{ ($entry['score'] / $maxPhq) * 100 }}%;
                                       animation-delay: {{ $i * 0.12 }}s;
                                       background: {{ $entry['score'] >= 15 ? 'linear-gradient(to top, #EF4444, #F472B6)' : ($entry['score'] >= 10 ? 'linear-gradient(to top, #FBBF24, #EF4444)' : 'linear-gradient(to top, #8B5CF6, #A78BFA)') }};">
                            </div>
                            <span class="text-xs text-gray-600">{{ $entry['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Threshold lines legend -->
                <div class="flex flex-wrap gap-3 mt-4 pt-4 border-t border-white/5">
                    <span class="flex items-center gap-1.5 text-xs text-green-400"><span
                            class="w-2 h-2 rounded-full bg-green-400"></span>Minimal (0–4)</span>
                    <span class="flex items-center gap-1.5 text-xs text-secondary"><span
                            class="w-2 h-2 rounded-full bg-secondary"></span>Mild (5–9)</span>
                    <span class="flex items-center gap-1.5 text-xs text-accent-amber"><span
                            class="w-2 h-2 rounded-full bg-accent-amber"></span>Moderate (10–14)</span>
                    <span class="flex items-center gap-1.5 text-xs text-accent-red"><span
                            class="w-2 h-2 rounded-full bg-accent-red"></span>Severe (15+)</span>
                </div>
            </section>

            <!-- UCLA Loneliness History -->
            <section class="glass rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-display font-600 text-white">UCLA Score History</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Loneliness score over time — lower is better</p>
                    </div>
                    <select
                        class="bg-transparent border border-white/10 text-xs text-gray-400 rounded-lg px-2 py-1 focus:outline-none input-field">
                        <option>Last 4 assessments</option>
                        <option>All time</option>
                    </select>
                </div>

                @php
                    $maxUcla = 80;
                @endphp

                <div class="flex items-end gap-6 h-36 px-2">
                    @foreach ($uclaHistory as $i => $entry)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <span
                                class="text-xs font-display font-700 {{ $entry['score'] >= 50 ? 'text-accent-red' : ($entry['score'] >= 35 ? 'text-accent-amber' : 'text-green-400') }}">
                                {{ $entry['score'] }}
                            </span>
                            <div class="w-full rounded-t-lg chart-bar"
                                style="height: {{ ($entry['score'] / $maxUcla) * 100 }}%;
                                       animation-delay: {{ $i * 0.12 }}s;
                                       background: {{ $entry['score'] >= 50 ? 'linear-gradient(to top, #EF4444, #F472B6)' : ($entry['score'] >= 35 ? 'linear-gradient(to top, #FBBF24, #EF4444)' : 'linear-gradient(to top, #34D399, #10B981)') }};">
                            </div>
                            <span class="text-xs text-gray-600">{{ $entry['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- UCLA Threshold legend -->
                <div class="flex flex-wrap gap-3 mt-4 pt-4 border-t border-white/5">
                    <span class="flex items-center gap-1.5 text-xs text-green-400"><span
                            class="w-2 h-2 rounded-full bg-green-400"></span>Low (20–34)</span>
                    <span class="flex items-center gap-1.5 text-xs text-accent-amber"><span
                            class="w-2 h-2 rounded-full bg-accent-amber"></span>Moderate (35–49)</span>
                    <span class="flex items-center gap-1.5 text-xs text-accent-red"><span
                            class="w-2 h-2 rounded-full bg-accent-red"></span>High (50–80)</span>
                </div>
            </section>
        </div>

        <!-- Resources -->
        <section>
            <h2 class="font-display text-lg font-600 text-gray-300 mb-4">Mental Health Resources</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 stagger">
                @php
                    $resources = [
                        [
                            'icon' =>
                                'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                            'title' => 'Talk to a Therapist',
                            'desc' => 'Connect with a licensed mental health professional instantly.',
                            'color' => 'from-primary/30 to-secondary/20',
                            'icon_color' => 'text-secondary',
                            'btn' => 'Book Session',
                        ],
                        [
                            'icon' =>
                                'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                            'title' => 'Guided Meditations',
                            'desc' => 'Evidence-based mindfulness exercises and breathing techniques.',
                            'color' => 'from-accent-pink/30 to-primary/20',
                            'icon_color' => 'text-accent-pink',
                            'btn' => 'Explore',
                        ],
                        [
                            'icon' =>
                                'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                            'title' => 'Crisis Support',
                            'desc' => 'Immediate help and emergency contact lines available 24/7.',
                            'color' => 'from-accent-red/30 to-accent-pink/20',
                            'icon_color' => 'text-accent-red',
                            'btn' => 'Get Help',
                        ],
                    ];
                @endphp

                @foreach ($resources as $res)
                    <div class="glass rounded-2xl p-5 card-hover">
                        <div
                            class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $res['color'] }} flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 {{ $res['icon_color'] }}" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="{{ $res['icon'] }}" />
                            </svg>
                        </div>
                        <h4 class="font-display font-600 text-white text-sm mb-1">{{ $res['title'] }}</h4>
                        <p class="text-gray-500 text-xs leading-relaxed mb-4">{{ $res['desc'] }}</p>
                        <button
                            class="glass-light w-full py-2 rounded-xl text-xs text-gray-400 hover:text-white transition-colors font-medium">
                            {{ $res['btn'] }}
                        </button>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
