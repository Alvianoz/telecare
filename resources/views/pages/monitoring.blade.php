@extends('layouts.authenticated')

@section('title', 'Monitoring Dashboard')

@section('page-content')
    <div class="space-y-8 scroll-fade">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-display text-3xl font-700 text-white">Monitoring <span class="gradient-text">Dashboard</span>
                </h1>
                <p class="text-gray-500 text-sm mt-1">Real-time health metrics from your Synawatch</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="glass-light px-4 py-2 rounded-xl flex items-center gap-2">
                    <span
                        class="w-2 h-2 rounded-full {{ $device && $device->status === 'online' ? 'bg-green-400' : 'bg-gray-400' }} pulse-dot"></span>
                    <span class="text-xs text-gray-400">Live &bull; {{ $device->name ?? 'No Device' }}</span>
                </div>
                <button id="monitoringToggle" class="btn-primary text-white text-xs font-medium px-4 py-2 rounded-xl">
                    Start Monitoring
                </button>
            </div>
            {{-- Removed duplicate monitoring script to avoid redeclaration --}}
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 stagger">

            <!-- HRV -->
            <div class="stat-card rounded-2xl p-5 card-hover cursor-default">
                <div class="flex items-start justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary/30 to-primary/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span
                        class="text-xs text-green-400 bg-green-400/10 px-2 py-1 rounded-lg font-medium">{{ ($currentHrv ?? 0) > 70 ? 'Normal' : 'Low' }}</span>
                </div>
                <p class="text-gray-400 text-sm">Current HRV</p>
                <p class="font-display text-4xl font-700 text-white mt-1"><span id="stat-hrv">{{ $currentHrv ?? 0 }}</span> <span class="text-lg text-gray-500 font-400">bpm</span></p>
            </div>

            <!-- Sleep Quality -->
            <div class="stat-card rounded-2xl p-5 card-hover cursor-default">
                <div class="flex items-start justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-pink/30 to-accent-pink/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-accent-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </div>
                    <span
                        class="text-xs text-accent-pink bg-accent-pink/10 px-2 py-1 rounded-lg font-medium">{{ ($sleepQuality ?? 0) > 70 ? 'Good' : 'Average' }}</span>
                </div>
                <p class="text-gray-400 text-sm">Sleep Quality</p>
                <p class="font-display text-4xl font-700 text-white mt-1"><span id="stat-sleep">{{ $sleepQuality ?? 0 }}</span><span class="text-lg text-gray-500 font-400">%</span></p>
                <div class="mt-3 h-1.5 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-accent-pink to-secondary"
                        style="width: {{ $sleepQuality ?? 0 }}%"></div>
                </div>
            </div>

            <!-- Sweat Quality -->
            <div class="stat-card rounded-2xl p-5 card-hover cursor-default">
                <div class="flex items-start justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-accent-amber/30 to-accent-amber/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-accent-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                        </svg>
                    </div>
                    <span
                        class="text-xs text-accent-amber bg-accent-amber/10 px-2 py-1 rounded-lg font-medium">{{ ($sweatQuality ?? 0) > 60 ? 'Good' : 'Average' }}</span>
                </div>
                <p class="text-gray-400 text-sm">Sweat Quality</p>
                <p class="font-display text-4xl font-700 text-white mt-1"><span id="stat-sweat">{{ $sweatQuality ?? 0 }}</span><span class="text-lg text-gray-500 font-400">%</span></p>
                <div class="mt-3 h-1.5 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-accent-amber to-accent-red"
                        style="width: {{ $sweatQuality ?? 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 stagger">

            <!-- HRV Chart -->
            <div class="glass rounded-2xl p-6 card-hover">
                <div class="flex items-start justify-between mb-1">
                    <div>
                        <h3 class="font-display font-600 text-white">Heart Rate Variability (HRV)</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Higher values indicate better adaptability.</p>
                    </div>
                </div>

                <div class="mt-6">
                    <canvas id="hrvChart" height="120"></canvas>
                </div>
            </div>


            <!-- Stress Level Chart -->
            <div class="glass rounded-2xl p-6 card-hover">
                <div class="flex items-start justify-between mb-1">
                    <div>
                        <h3 class="font-display font-600 text-white">Stress Level</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Try to keep stress below 50.</p>
                    </div>
                </div>

                <div class="mt-6">
                    <canvas id="stressChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- AI Summary -->
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-accent-pink flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-600 text-white">AI Summary</h3>
                </div>
                <button id="generateBtn" onclick="generateSummary()"
                    class="btn-primary text-white text-sm font-medium px-5 py-2 rounded-xl relative z-10">
                    Generate
                </button>
            </div>
            <div id="aiSummary" class="min-h-20 rounded-xl bg-white/3 border border-white/5 p-4">
                <p class="text-gray-500 text-sm">Click "Generate" to get an AI-powered analysis of your health metrics.</p>
            </div>
        </div>
    </div>


    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        // Chart.js initialization
        let hrvLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        let hrvData = [65, 72, 58, 80, 76, 69, 74];
        let stressLabels = hrvLabels.slice();
        let stressData = [40, 55, 35, 60, 45, 30, 50];

        const hrvChartCtx = document.getElementById('hrvChart');
        const stressChartCtx = document.getElementById('stressChart');
        const hrvStat = document.getElementById('stat-hrv');
        const sleepStat = document.getElementById('stat-sleep');
        const sweatStat = document.getElementById('stat-sweat');
        const toggleBtn = document.getElementById('monitoringToggle');

        let hrvChart = null;
        let stressChart = null;
        let monitoring = false;
        let monitoringInterval = null;

        // Only initialize charts if canvas elements exist
        if (hrvChartCtx && stressChartCtx) {
            hrvChart = new Chart(hrvChartCtx, {
                type: 'line',
                data: {
                    labels: hrvLabels,
                    datasets: [{
                        data: hrvData,
                        borderColor: '#A78BFA',
                        backgroundColor: 'rgba(167, 139, 250, 0.15)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: 0, max: 120, ticks: { color: '#6B7280' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        x: { ticks: { color: '#6B7280' }, grid: { display: false } }
                    }
                }
            });

            stressChart = new Chart(stressChartCtx, {
                type: 'bar',
                data: {
                    labels: stressLabels,
                    datasets: [{
                        data: stressData,
                        backgroundColor: stressData.map(v => v > 50 ? '#EF4444' : '#8B5CF6')
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: 0, max: 100, ticks: { color: '#6B7280' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        x: { ticks: { color: '#6B7280' }, grid: { display: false } }
                    }
                }
            });
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                monitoring = !monitoring;
                toggleBtn.textContent = monitoring ? 'Stop Monitoring' : 'Start Monitoring';
                if (monitoring) {
                    monitoringInterval = setInterval(postRandomData, 2000);
                } else {
                    clearInterval(monitoringInterval);
                }
            });
        }

        function postRandomData() {
            const hrv = Math.floor(Math.random() * 40) + 60;
            const sleep_quality = Math.floor(Math.random() * 40) + 60;
            const sweat_quality = Math.floor(Math.random() * 50) + 40;
            const stress_level = Math.floor(Math.random() * 60) + 20;

            // Defensive: check meta tag exists before getAttribute
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

            fetch('/monitoring/generate-random', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    hrv,
                    sleep_quality,
                    sweat_quality,
                    stress_level
                })
            }).then(res => res.json()).then(data => {
                // Update stat cards
                if (hrvStat) hrvStat.textContent = hrv;
                if (sleepStat) sleepStat.textContent = sleep_quality;
                if (sweatStat) sweatStat.textContent = sweat_quality;

                // Update charts
                const now = new Date();
                const label = now.toLocaleString('en-US', {
                    weekday: 'short',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // HRV
                if (hrvChart) {
                    hrvLabels.push(label);
                    hrvData.push(hrv);
                    if (hrvLabels.length > 14) {
                        hrvLabels.shift();
                        hrvData.shift();
                    }
                    hrvChart.data.labels = hrvLabels;
                    hrvChart.data.datasets[0].data = hrvData;
                    hrvChart.update();
                }

                // Stress
                if (stressChart) {
                    stressLabels.push(label);
                    stressData.push(stress_level);
                    if (stressLabels.length > 14) {
                        stressLabels.shift();
                        stressData.shift();
                    }
                    stressChart.data.labels = stressLabels;
                    stressChart.data.datasets[0].data = stressData;
                    stressChart.data.datasets[0].backgroundColor = stressData.map(v => v > 50 ? '#EF4444' : '#8B5CF6');
                    stressChart.update();
                }
            });
        }
        </script>

        <script>
            function generateSummary() {
                const btn = document.getElementById('generateBtn');
                const summary = document.getElementById('aiSummary');
                btn.textContent = 'Analyzing...';
                btn.disabled = true;
                summary.innerHTML =
                    '<div class="flex gap-2 items-center"><div class="w-4 h-4 border-2 border-secondary border-t-transparent rounded-full animate-spin"></div><span class="text-gray-400 text-sm">Generating AI summary...</span></div>';

                setTimeout(() => {
                    summary.innerHTML = `<p class="text-gray-300 text-sm leading-relaxed">
            Your overall health metrics look <span class="text-green-400 font-medium">positive</span> this week.
            HRV at <span class="text-secondary font-medium">80 bpm</span> indicates good cardiovascular adaptability.
            Sleep quality of <span class="text-accent-pink font-medium">78%</span> is within healthy range â€” aim for 85%+ by maintaining a consistent sleep schedule.
            Sweat quality at <span class="text-accent-amber font-medium">56%</span> suggests moderate hydration; consider increasing water intake.
            Stress levels spiked on Wednesday and Friday â€” these may correlate with high-activity days. Consider adding 10 minutes of mindfulness.
        </p>`;
                    btn.textContent = 'Regenerate';
                    btn.disabled = false;
                }, 2000);
            }
        </script>
    @endpush
@endsection
