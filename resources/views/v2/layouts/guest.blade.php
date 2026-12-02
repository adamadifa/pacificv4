<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Login' }} | Enterprise Portal</title>

    <!-- Favicon & PWA -->
    <link rel="icon" type="image/x-icon" href="{{ asset('/assets/img/favicon/favicon.ico') }}" />
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <meta name="theme-color" content="#284c9a">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Compiled Tailwind CSS & JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Theme Initializer -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        @keyframes subtleFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes gridDrift {
            0% { background-position: 0 0; }
            100% { background-position: 32px 32px; }
        }
        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            25%, 75% { transform: translateX(-3px); }
            50% { transform: translateX(3px); }
        }
        @keyframes saberRight {
            0% { transform: translateX(-30vw); opacity: 0; }
            12% { opacity: 1; }
            88% { opacity: 1; }
            100% { transform: translateX(120vw); opacity: 0; }
        }
        @keyframes saberLeft {
            0% { transform: translateX(120vw); opacity: 0; }
            12% { opacity: 1; }
            88% { opacity: 1; }
            100% { transform: translateX(-30vw); opacity: 0; }
        }
        @keyframes saberDown {
            0% { transform: translateY(-30vh); opacity: 0; }
            12% { opacity: 1; }
            88% { opacity: 1; }
            100% { transform: translateY(120vh); opacity: 0; }
        }
        @keyframes saberUp {
            0% { transform: translateY(120vh); opacity: 0; }
            12% { opacity: 1; }
            88% { opacity: 1; }
            100% { transform: translateY(-30vh); opacity: 0; }
        }

        .saber-h-right {
            position: absolute;
            left: 0;
            width: 260px;
            height: 2px;
            border-radius: 9999px;
            background: linear-gradient(90deg, transparent 0%, rgba(56, 189, 248, 0.45) 40%, rgba(186, 230, 253, 0.9) 82%, #ffffff 95%, transparent 100%);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.95), 0 0 24px rgba(56, 189, 248, 0.75), 0 0 42px rgba(96, 165, 250, 0.55);
            will-change: transform, opacity;
        }
        .saber-h-left {
            position: absolute;
            left: 0;
            width: 240px;
            height: 2px;
            border-radius: 9999px;
            background: linear-gradient(270deg, transparent 0%, rgba(56, 189, 248, 0.45) 40%, rgba(186, 230, 253, 0.9) 82%, #ffffff 95%, transparent 100%);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.95), 0 0 24px rgba(56, 189, 248, 0.75), 0 0 42px rgba(96, 165, 250, 0.55);
            will-change: transform, opacity;
        }
        .saber-v-down {
            position: absolute;
            top: 0;
            width: 2px;
            height: 240px;
            border-radius: 9999px;
            background: linear-gradient(180deg, transparent 0%, rgba(56, 189, 248, 0.45) 40%, rgba(186, 230, 253, 0.9) 82%, #ffffff 95%, transparent 100%);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.95), 0 0 24px rgba(56, 189, 248, 0.75), 0 0 42px rgba(96, 165, 250, 0.55);
            will-change: transform, opacity;
        }
        .saber-v-up {
            position: absolute;
            top: 0;
            width: 2px;
            height: 220px;
            border-radius: 9999px;
            background: linear-gradient(0deg, transparent 0%, rgba(56, 189, 248, 0.45) 40%, rgba(186, 230, 253, 0.9) 82%, #ffffff 95%, transparent 100%);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.95), 0 0 24px rgba(56, 189, 248, 0.75), 0 0 42px rgba(96, 165, 250, 0.55);
            will-change: transform, opacity;
        }
        @keyframes mascotEnter {
            from { opacity: 0; transform: translateY(28px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes mascotFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.6deg); }
        }
        @keyframes mascotPulseGlow {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.06); }
        }
        .anim-mascot-enter {
            animation: mascotEnter 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }
        .anim-mascot-float {
            animation: mascotFloat 4.6s ease-in-out infinite;
            transform-origin: bottom center;
            will-change: transform;
        }
        .anim-mascot-glow {
            animation: mascotPulseGlow 4.6s ease-in-out infinite;
        }
        @keyframes mascotWave {
            0%, 55%, 100% { transform: rotate(0deg); }
            10%, 30% { transform: rotate(-6.5deg); }
            20%, 40% { transform: rotate(4deg); }
        }
        @keyframes mascotBlink {
            0%, 44%, 49%, 91%, 96%, 100% { transform: scaleY(0); opacity: 0; }
            46.5%, 93.5% { transform: scaleY(1); opacity: 1; }
        }
        .anim-mascot-wave {
            animation: mascotWave 4.2s ease-in-out infinite;
            will-change: transform;
        }
        .mascot-eyelid {
            position: absolute;
            top: 23.6%;
            height: 2.0%;
            border-radius: 50% 50% 45% 45%;
            background: linear-gradient(180deg, rgba(226, 174, 144, 0.96) 0%, #cf9272 84%, #2a1d19 100%);
            transform-origin: top center;
            animation: mascotBlink 5.5s ease-in-out infinite;
            pointer-events: none;
        }

        .anim-card-in {
            animation: subtleFadeUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-shake {
            animation: shakeError 0.3s ease-in-out;
        }

        .royal-canvas {
            background-color: #284c9a;
            background-image:
                radial-gradient(circle at 20% 15%, rgba(255, 255, 255, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(15, 23, 42, 0.45) 0%, transparent 55%),
                linear-gradient(155deg, #284c9a 0%, #1e3a78 55%, #132550 100%);
        }

        .tech-grid {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: radial-gradient(ellipse at center, black 35%, transparent 85%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 35%, transparent 85%);
            animation: gridDrift 24s linear infinite;
        }
    </style>
</head>
<body class="royal-canvas min-h-full font-sans text-slate-800 dark:text-slate-100 flex flex-col items-center justify-center p-4 sm:p-6 antialiased selection:bg-white selection:text-[#284c9a] relative overflow-x-hidden">

    <!-- Subtle Tech Grid + Line Saber Overlay -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 tech-grid"></div>
        <!-- Horizontal Saber Beams -->
        <div class="saber-h-right" style="top: 19%; animation: saberRight 6.5s linear infinite;"></div>
        <div class="saber-h-left" style="top: 52%; animation: saberLeft 8.5s linear 1.8s infinite;"></div>
        <div class="saber-h-right" style="top: 81%; animation: saberRight 7.5s linear 3.2s infinite;"></div>
        <!-- Vertical Saber Beams -->
        <div class="saber-v-down" style="left: 16%; animation: saberDown 7s linear 0.8s infinite;"></div>
        <div class="saber-v-up" style="left: 50%; animation: saberUp 9s linear 2.5s infinite;"></div>
        <div class="saber-v-down" style="left: 84%; animation: saberDown 6.8s linear 4.1s infinite;"></div>
    </div>

    <!-- Top Right Theme Toggle -->
    <div class="w-full max-w-[420px] flex justify-end mb-1 relative z-20">
        <button id="themeToggleBtn" type="button" title="Ganti Mode (Light / Dark)"
            class="w-9 h-9 rounded-xl text-white/80 hover:text-white bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 transition active:scale-95 flex items-center justify-center cursor-pointer">
            <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-300"></i>
            <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
        </button>
    </div>

    <!-- Main Stage: Character Peeking Above & Behind Card -->
    <div class="w-full max-w-[420px] flex flex-col items-center relative z-10">

        <!-- Animated Character Behind Top of Card -->
        <div class="relative z-0 -mb-5 sm:-mb-6 flex flex-col items-center select-none anim-mascot-enter pointer-events-none">
            <div class="anim-mascot-glow absolute top-4 w-48 h-48 rounded-full bg-sky-400/20 blur-3xl pointer-events-none"></div>
            <div id="mascotParallax" class="relative z-10 transition-transform duration-200 ease-out">
                <img src="{{ asset('assets/img/mascot-makmur.gif') }}"
                    alt="Karakter Portal"
                    class="w-[210px] sm:w-[240px] h-auto object-contain drop-shadow-[0_15px_25px_rgba(10,20,50,0.45)]">
            </div>
        </div>

        <!-- Clean Architectural Card (In Front of Character Bottom) -->
        <div class="w-full bg-white dark:bg-slate-900 border border-white/20 dark:border-slate-800 rounded-2xl p-7 sm:p-8 shadow-2xl shadow-slate-950/35 space-y-6 relative z-10 anim-card-in">

            <!-- Brand Header -->
            <div class="flex items-center gap-3.5 pb-5 border-b border-slate-100 dark:border-slate-800">
                <div class="w-11 h-11 rounded-xl bg-[#284c9a]/10 dark:bg-blue-950/60 border border-[#284c9a]/15 dark:border-blue-800/50 flex items-center justify-center p-2 shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain"
                        onerror="this.onerror=null; this.src='{{ asset('assets/img/logo/logoportal.png') }}';">
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">Enterprise Portal</h1>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-slate-400 mt-0.5">Sistem Informasi Manajemen</p>
                </div>
            </div>

            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </div>

    <!-- Minimal Footer -->
    <div class="mt-6 text-center text-[11px] font-medium text-white/60 relative z-10">
        &copy; {{ date('Y') }} Hak Cipta Dilindungi.
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }

            const toggleBtn = document.getElementById('themeToggleBtn');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                });
            }

            // Interactive subtle mouse parallax for character
            const mascot = document.getElementById('mascotParallax');
            if (mascot && window.matchMedia('(pointer: fine)').matches) {
                document.addEventListener('mousemove', function (e) {
                    const x = (e.clientX / window.innerWidth - 0.5) * 14;
                    const y = (e.clientY / window.innerHeight - 0.5) * 10;
                    mascot.style.transform = `perspective(900px) rotateY(${x * 0.45}deg) rotateX(${-y * 0.45}deg) translate3d(${x * 0.5}px, ${y * 0.4}px, 0)`;
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
