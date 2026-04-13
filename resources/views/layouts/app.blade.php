<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeleCare – @yield('title', 'Health Platform')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <script>
        // Apply saved theme immediately to prevent flash
        (function () {
            const saved = localStorage.getItem('telecare-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'display': ['Syne', 'sans-serif'],
                        'body': ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: '#8B5CF6',
                        secondary: '#A78BFA',
                        accent: {
                            amber: '#FBBF24',
                            red: '#EF4444',
                            pink: '#F472B6',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* ─── DARK THEME (default) ─────────────────────────── */
        :root,
        [data-theme="dark"] {
            --bg-base: #0F0A1E;
            --bg-mesh1: rgba(139, 92, 246, 0.15);
            --bg-mesh2: rgba(167, 139, 250, 0.10);
            --bg-mesh3: rgba(244, 114, 182, 0.08);

            --text-primary: #F5F3FF;
            --text-muted: #9CA3AF;
            --text-subtle: #6B7280;
            --text-faint: #4B5563;

            --glass-bg: rgba(255, 255, 255, 0.04);
            --glass-border: rgba(139, 92, 246, 0.20);
            --glass-light-bg: rgba(139, 92, 246, 0.08);
            --glass-light-bdr: rgba(139, 92, 246, 0.25);

            --input-bg: rgba(255, 255, 255, 0.05);
            --input-color: #F5F3FF;
            --input-ph: rgba(167, 139, 250, 0.40);
            --input-focus-bg: rgba(139, 92, 246, 0.10);

            --stat-bg: rgba(139, 92, 246, 0.08);
            --stat-border: rgba(139, 92, 246, 0.20);
            --stat-hover-bg: rgba(139, 92, 246, 0.15);
            --stat-hover-bdr: rgba(139, 92, 246, 0.40);

            --scrollbar-track: #0F0A1E;
            --scrollbar-thumb: #8B5CF6;

            --nav-select-bg: transparent;
            --nav-select-bdr: rgba(255, 255, 255, 0.10);
            --nav-select-clr: #9CA3AF;

            --card-hover-bdr: rgba(139, 92, 246, 0.50);

            --table-row-hover: rgba(255, 255, 255, 0.03);
            --border-subtle: rgba(255, 255, 255, 0.05);

            --danger-border: rgba(239, 68, 68, 0.20);
            --danger-inner-border: rgba(239, 68, 68, 0.10);
        }

        /* ─── LIGHT THEME ─────────────────────────────────── */
        [data-theme="light"] {
            --bg-base: #F4F0FF;
            --bg-mesh1: rgba(139, 92, 246, 0.10);
            --bg-mesh2: rgba(167, 139, 250, 0.07);
            --bg-mesh3: rgba(244, 114, 182, 0.06);

            --text-primary: #1A0845;
            --text-muted: #4B5563;
            --text-subtle: #6B7280;
            --text-faint: #9CA3AF;

            --glass-bg: rgba(255, 255, 255, 0.72);
            --glass-border: rgba(139, 92, 246, 0.22);
            --glass-light-bg: rgba(139, 92, 246, 0.10);
            --glass-light-bdr: rgba(139, 92, 246, 0.28);

            --input-bg: rgba(255, 255, 255, 0.90);
            --input-color: #1A0845;
            --input-ph: rgba(107, 114, 128, 0.60);
            --input-focus-bg: rgba(139, 92, 246, 0.06);

            --stat-bg: rgba(255, 255, 255, 0.80);
            --stat-border: rgba(139, 92, 246, 0.20);
            --stat-hover-bg: rgba(255, 255, 255, 0.95);
            --stat-hover-bdr: rgba(139, 92, 246, 0.40);

            --scrollbar-track: #F4F0FF;
            --scrollbar-thumb: #8B5CF6;

            --nav-select-bg: rgba(255, 255, 255, 0.70);
            --nav-select-bdr: rgba(139, 92, 246, 0.25);
            --nav-select-clr: #4B5563;

            --card-hover-bdr: rgba(139, 92, 246, 0.45);

            --table-row-hover: rgba(139, 92, 246, 0.04);
            --border-subtle: rgba(139, 92, 246, 0.10);

            --danger-border: rgba(239, 68, 68, 0.25);
            --danger-inner-border: rgba(239, 68, 68, 0.12);
        }

        /* ─── BASE STYLES ──────────────────────────────────── */
        * { font-family: 'DM Sans', sans-serif; }

        .font-display { font-family: 'Syne', sans-serif; }

        body {
            background: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background 0.35s ease, color 0.35s ease;
        }

        .mesh-bg {
            background:
                radial-gradient(ellipse at 20% 50%, var(--bg-mesh1) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, var(--bg-mesh2) 0%, transparent 50%),
                radial-gradient(ellipse at 60% 80%, var(--bg-mesh3) 0%, transparent 40%),
                var(--bg-base);
            transition: background 0.35s ease;
        }

        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            transition: background 0.35s ease, border-color 0.35s ease;
        }

        .glass-light {
            background: var(--glass-light-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-light-bdr);
            transition: background 0.35s ease, border-color 0.35s ease;
        }

        .gradient-text {
            background: linear-gradient(135deg, #A78BFA 0%, #F472B6 50%, #FBBF24 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 50%, #F472B6 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #7C3AED 0%, #8B5CF6 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-primary:hover::before { opacity: 1; }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 30px rgba(139, 92, 246, 0.4);
        }

        .nav-link {
            position: relative;
            transition: color 0.2s;
            color: var(--text-muted);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #8B5CF6, #F472B6);
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }

        .nav-link:hover,
        .nav-link.active { color: #A78BFA; }

        .card-hover { transition: all 0.3s ease; }

        .card-hover:hover {
            transform: translateY(-4px);
            border-color: var(--card-hover-bdr);
            box-shadow: 0 20px 60px rgba(139, 92, 246, 0.15);
        }

        .input-field {
            background: var(--input-bg);
            border: 1px solid var(--glass-light-bdr);
            color: var(--input-color);
            transition: all 0.3s;
        }

        .input-field::placeholder { color: var(--input-ph); }

        .input-field:focus {
            outline: none;
            border-color: #8B5CF6;
            background: var(--input-focus-bg);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
        }

        .input-field option {
            background: var(--bg-base);
            color: var(--input-color);
        }

        .stat-card {
            background: var(--stat-bg);
            border: 1px solid var(--stat-border);
            transition: all 0.3s;
        }

        .stat-card:hover {
            background: var(--stat-hover-bg);
            border-color: var(--stat-hover-bdr);
        }

        /* ─── TEXT OVERRIDES ───────────────────────────────── */
        .text-white       { color: var(--text-primary) !important; }
        .text-gray-300    { color: var(--text-muted)   !important; }
        .text-gray-400    { color: var(--text-muted)   !important; }
        .text-gray-500    { color: var(--text-subtle)  !important; }
        .text-gray-600    { color: var(--text-faint)   !important; }

        /* ─── LIGHT THEME OVERRIDES ────────────────────────── */
        [data-theme="light"] .bg-white\/10        { background-color: rgba(139, 92, 246, 0.12) !important; }
        [data-theme="light"] .bg-white\/3         { background-color: rgba(255, 255, 255, 0.80) !important; }
        [data-theme="light"] .bg-white\/\[0\.03\] { background-color: rgba(255, 255, 255, 0.80) !important; }
        [data-theme="light"] .border-white\/5     { border-color: rgba(139, 92, 246, 0.12) !important; }
        [data-theme="light"] .border-white\/10    { border-color: rgba(139, 92, 246, 0.18) !important; }
        [data-theme="light"] .bg-black\/60        { background-color: rgba(26, 8, 69, 0.50) !important; }

        /* Table rows in light mode */
        [data-theme="light"] tr:hover td { background-color: var(--table-row-hover); }

        /* Select dropdowns */
        [data-theme="light"] select.bg-transparent {
            background: var(--nav-select-bg);
            border-color: var(--nav-select-bdr);
            color: var(--nav-select-clr);
        }

        /* Danger zone borders */
        .danger-border  { border-color: var(--danger-border); }
        .danger-iborder { border-color: var(--danger-inner-border); }

        /* Auth page panel blurs */
        [data-theme="light"] .auth-blur-1 { background: rgba(139, 92, 246, 0.12) !important; }
        [data-theme="light"] .auth-blur-2 { background: rgba(244, 114, 182, 0.08) !important; }

        /* ─── THEME TOGGLE ─────────────────────────────────── */
        .theme-toggle {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--glass-light-bg);
            border: 1px solid var(--glass-light-bdr);
            color: var(--text-muted);
        }

        .theme-toggle:hover {
            color: #A78BFA;
            border-color: rgba(139, 92, 246, 0.5);
            transform: rotate(15deg);
        }

        .theme-toggle .icon-sun  { display: none; }
        .theme-toggle .icon-moon { display: block; }

        [data-theme="light"] .theme-toggle .icon-sun  { display: block; }
        [data-theme="light"] .theme-toggle .icon-moon { display: none; }

        /* Floating toggle for auth / standalone pages */
        .theme-toggle-float {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 100;
        }

        /* ─── ANIMATIONS ───────────────────────────────────── */
        .pulse-dot { animation: pulse 2s infinite; }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.6; transform: scale(1.2); }
        }

        .chart-bar {
            background: linear-gradient(to top, #8B5CF6, #F472B6);
            border-radius: 4px 4px 0 0;
            animation: growUp 0.8s ease-out forwards;
            transform-origin: bottom;
        }

        @keyframes growUp {
            from { transform: scaleY(0); }
            to   { transform: scaleY(1); }
        }

        .scroll-fade { animation: fadeInUp 0.6s ease-out forwards; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .stagger > * { animation: fadeInUp 0.5s ease-out both; }
        .stagger > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger > *:nth-child(5) { animation-delay: 0.5s; }

        ::-webkit-scrollbar       { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 3px; }
    </style>
    @stack('styles')
</head>

<body class="mesh-bg">
    @yield('content')
    @stack('scripts')
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('telecare-theme', next);
        }
    </script>
</body>

</html>