@extends('layouts.guest')

@section('content')
    @if (!$errors->any())
        <!-- PORTAL 5.0 TECHNO HUD SPLASH SCREEN -->
        <div id="portal5Splash"
            style="display: none; position: fixed; inset: 0; width: 100vw; height: 100vh; z-index: 99999; background-color: #050914; background-image: radial-gradient(circle at 50% 45%, rgba(40, 76, 154, 0.28) 0%, rgba(5, 9, 20, 0.96) 70%), linear-gradient(rgba(56, 189, 248, 0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px); background-size: 100% 100%, 36px 36px, 36px 36px; flex-direction: column; align-items: center; justify-content: center; padding: 24px; color: #f8fafc; overflow: hidden; transition: opacity 0.45s cubic-bezier(0.4, 0, 0.2, 1), transform 0.45s cubic-bezier(0.4, 0, 0.2, 1);">

            <!-- Scanline Sweep -->
            <div class="techno-scanline"></div>

            <!-- HUD Corner Brackets -->
            <div style="position: absolute; top: 20px; left: 20px; width: 22px; height: 22px; border-top: 2px solid rgba(56, 189, 248, 0.5); border-left: 2px solid rgba(56, 189, 248, 0.5);"></div>
            <div style="position: absolute; top: 20px; right: 20px; width: 22px; height: 22px; border-top: 2px solid rgba(56, 189, 248, 0.5); border-right: 2px solid rgba(56, 189, 248, 0.5);"></div>
            <div style="position: absolute; bottom: 20px; left: 20px; width: 22px; height: 22px; border-bottom: 2px solid rgba(56, 189, 248, 0.5); border-left: 2px solid rgba(56, 189, 248, 0.5);"></div>
            <div style="position: absolute; bottom: 20px; right: 20px; width: 22px; height: 22px; border-bottom: 2px solid rgba(56, 189, 248, 0.5); border-right: 2px solid rgba(56, 189, 248, 0.5);"></div>

            <!-- Top Telemetry Header -->
            <div style="position: absolute; top: 24px; left: 52px; right: 52px; display: flex; justify-content: space-between; align-items: center; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 10px; letter-spacing: 0.14em; color: rgba(148, 163, 184, 0.75);">
                <span>PACIFIC // SYS_BOOT</span>
                <span style="color: #38bdf8;">BUILD_5.0.0</span>
            </div>

            <!-- Center HUD Core -->
            <div class="splash-enter" style="position: relative; z-index: 10; max-width: 440px; width: 100%; display: flex; flex-direction: column; align-items: center; gap: 18px;">
                <!-- Rotating SVG HUD Rings + Logo -->
                <div style="position: relative; width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                    <svg class="techno-spin-cw" viewBox="0 0 140 140" style="position: absolute; inset: 0; width: 100%; height: 100%;">
                        <circle cx="70" cy="70" r="64" fill="none" stroke="rgba(56, 189, 248, 0.25)" stroke-width="1.5" stroke-dasharray="28 12 6 12" />
                        <circle cx="70" cy="70" r="56" fill="none" stroke="rgba(59, 130, 246, 0.5)" stroke-width="1" stroke-dasharray="4 8" />
                    </svg>
                    <svg class="techno-spin-ccw" viewBox="0 0 140 140" style="position: absolute; inset: 0; width: 100%; height: 100%;">
                        <circle cx="70" cy="70" r="48" fill="none" stroke="#38bdf8" stroke-width="1.5" stroke-dasharray="45 95" stroke-linecap="round" />
                    </svg>
                    <img src="{{ asset('assets/img/logo/logoportal64.png') }}" alt="Pacific Portal" style="position: relative; z-index: 2; width: 48px; height: 48px; object-fit: contain; filter: drop-shadow(0 0 18px rgba(56, 189, 248, 0.45));">
                </div>

                <!-- IT Mascot -->
                <div class="techno-float" style="position: relative; display: flex; justify-content: center; margin-top: -6px;">
                    <img src="{{ asset('assets/img/it-mascot.gif') }}" alt="IT Support"
                        style="height: 135px; width: auto; object-fit: contain; filter: drop-shadow(0 12px 24px rgba(56, 189, 248, 0.28));">
                </div>

                <!-- Title -->
                <div style="text-align: center;">
                    <div style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11px; letter-spacing: 0.22em; color: #38bdf8; margin-bottom: 6px; font-weight: 700;">
                        SYSTEM UPGRADE COMPLETE
                    </div>
                    <h1 style="font-size: 30px; font-weight: 900; letter-spacing: 0.04em; margin: 0; text-transform: uppercase;">
                        PORTAL <span style="color: #38bdf8;">5.0</span>
                    </h1>
                </div>

                <!-- Boot Log Readout -->
                <div style="width: 100%; background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 10px; padding: 12px 14px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11px; line-height: 1.75; text-align: left; color: #94a3b8;">
                    <div id="bootLine1" style="opacity: 0; transition: opacity 0.25s ease;"><span style="color: #34d399;">[OK]</span> UI_ENGINE_V2 .......... <span style="color: #e2e8f0;">MOUNTED</span></div>
                    <div id="bootLine2" style="opacity: 0; transition: opacity 0.25s ease;"><span style="color: #34d399;">[OK]</span> WORKFLOW_MODULES ...... <span style="color: #e2e8f0;">SYNCED</span></div>
                    <div id="bootLine3" style="opacity: 0; transition: opacity 0.25s ease;"><span style="color: #38bdf8;">[&gt;&gt;]</span> PORTAL_5.0_RUNTIME .... <span style="color: #38bdf8;">ACTIVE</span></div>
                </div>

                <!-- Progress Bar + Counter -->
                <div style="width: 100%; display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; justify-content: space-between; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 10px; letter-spacing: 0.1em; color: #94a3b8;">
                        <span>INITIALIZING INTERFACE</span>
                        <span id="splashPercent" style="color: #38bdf8; font-weight: 700;">0%</span>
                    </div>
                    <div style="width: 100%; height: 5px; background: rgba(30, 41, 59, 0.9); border-radius: 9999px; overflow: hidden; border: 1px solid rgba(56, 189, 248, 0.2);">
                        <div id="splashProgress" style="height: 100%; width: 0%; background: linear-gradient(90deg, #284c9a, #38bdf8); box-shadow: 0 0 12px rgba(56, 189, 248, 0.8); transition: width 9900ms linear;"></div>
                    </div>
                </div>

                <!-- Skip Button -->
                <button type="button" id="skipSplashBtn"
                    style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11px; letter-spacing: 0.12em; padding: 7px 16px; border-radius: 8px; background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.35); color: #bae6fd; cursor: pointer;">
                    [ SKIP &gt;&gt; ]
                </button>
            </div>
        </div>

        <style>
            @keyframes splashFadeUp {
                from { opacity: 0; transform: translateY(14px) scale(0.97); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            @keyframes technoSpinCW {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            @keyframes technoSpinCCW {
                from { transform: rotate(360deg); }
                to { transform: rotate(0deg); }
            }
            @keyframes technoScan {
                0% { transform: translateY(-10vh); opacity: 0; }
                15% { opacity: 0.55; }
                85% { opacity: 0.55; }
                100% { transform: translateY(110vh); opacity: 0; }
            }
            @keyframes technoFloat {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-6px); }
            }
            .splash-enter { animation: splashFadeUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
            .techno-spin-cw { animation: technoSpinCW 14s linear infinite; }
            .techno-spin-ccw { animation: technoSpinCCW 7s linear infinite; }
            .techno-float { animation: technoFloat 2.8s ease-in-out infinite; }
            .techno-scanline {
                position: absolute;
                left: 0;
                right: 0;
                height: 2px;
                background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.6), transparent);
                box-shadow: 0 0 18px rgba(56, 189, 248, 0.5);
                pointer-events: none;
                animation: technoScan 3.2s linear infinite;
            }
        </style>
    @endif

    <!-- Status Alert -->
    @if (session('status'))
        <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-semibold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- Validation Errors Alert -->
    @if ($errors->any())
        <div class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-medium space-y-1 anim-shake">
            <div class="flex items-center gap-2 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-500"></i>
                <span>Gagal Masuk:</span>
            </div>
            <ul class="list-disc list-inside pl-1 text-[11px] space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="loginForm" method="POST" action="{{ route('login') }}" novalidate class="space-y-4">
        @csrf

        <!-- Username / Email Field -->
        <div class="field-group space-y-1.5">
            <label for="id_user" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                Username / Email
            </label>
            <div class="relative group">
                <div class="input-prefix-icon absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#284c9a] dark:group-focus-within:text-blue-400 transition-colors">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </div>
                <input
                    id="id_user"
                    type="text"
                    name="id_user"
                    value="{{ old('id_user') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Username atau email"
                    class="w-full h-[40px] pl-10 pr-4 bg-slate-50 dark:bg-slate-950 focus:bg-white dark:focus:bg-slate-950 border border-slate-200 dark:border-slate-800 focus:border-[#284c9a] rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/15 transition duration-150"
                >
            </div>
            @error('id_user')
                <p class="text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field -->
        <div class="field-group space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="password" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                    Password
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-[#284c9a] dark:text-blue-400 hover:underline">
                        Lupa password?
                    </a>
                @endif
            </div>

            <div class="relative group">
                <div class="input-prefix-icon absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#284c9a] dark:group-focus-within:text-blue-400 transition-colors">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </div>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full h-[40px] pl-10 pr-10 bg-slate-50 dark:bg-slate-950 focus:bg-white dark:focus:bg-slate-950 border border-slate-200 dark:border-slate-800 focus:border-[#284c9a] rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/15 transition duration-150"
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    tabindex="-1"
                    title="Tampilkan / Sembunyikan Password"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition focus:outline-none cursor-pointer"
                >
                    <i data-lucide="eye" id="eyeIcon" class="w-4 h-4"></i>
                </button>
            </div>
            @error('password')
                <p class="text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me Checkbox -->
        <div class="flex items-center justify-between pt-0.5">
            <label for="remember" class="flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-600 dark:text-slate-400 select-none">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    class="w-4 h-4 rounded text-[#284c9a] focus:ring-[#284c9a] border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 cursor-pointer"
                >
                <span>Ingat saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="submitBtn"
            class="w-full h-[42px] rounded-xl bg-[#284c9a] hover:bg-[#1e3a78] active:scale-[0.99] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#284c9a]/25 flex items-center justify-center gap-2 transition duration-150 cursor-pointer"
        >
            <span>Masuk</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const splash = document.getElementById('portal5Splash');
        if (splash) {
            const splashKey = 'pacific_portal_v5_splash_seen';
            const alwaysPreviewSplash = true; // Ubah ke false setelah selesai cek tampilan
            if (alwaysPreviewSplash || !localStorage.getItem(splashKey)) {
                document.body.appendChild(splash);
                splash.style.display = 'flex';
                const progress = document.getElementById('splashProgress');
                const percentEl = document.getElementById('splashPercent');
                requestAnimationFrame(() => {
                    if (progress) progress.style.width = '100%';
                });

                setTimeout(() => { const el = document.getElementById('bootLine1'); if (el) el.style.opacity = '1'; }, 800);
                setTimeout(() => { const el = document.getElementById('bootLine2'); if (el) el.style.opacity = '1'; }, 3200);
                setTimeout(() => { const el = document.getElementById('bootLine3'); if (el) el.style.opacity = '1'; }, 6000);

                const startTime = performance.now();
                const pctTimer = setInterval(() => {
                    const pct = Math.min(100, Math.floor(((performance.now() - startTime) / 9850) * 100));
                    if (percentEl) percentEl.textContent = pct + '%';
                    if (pct >= 100) clearInterval(pctTimer);
                }, 50);

                const hideSplash = () => {
                    clearInterval(pctTimer);
                    localStorage.setItem(splashKey, '1');
                    splash.style.opacity = '0';
                    splash.style.transform = 'scale(1.02)';
                    setTimeout(() => splash.remove(), 450);
                };

                const timer = setTimeout(hideSplash, 10000);
                const skipBtn = document.getElementById('skipSplashBtn');
                if (skipBtn) {
                    skipBtn.addEventListener('click', () => {
                        clearTimeout(timer);
                        hideSplash();
                    });
                }
            } else {
                splash.remove();
            }
        }

        const loginForm = document.getElementById('loginForm');
        const idUserInput = document.getElementById('id_user');
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const eyeIcon = document.getElementById('eyeIcon');
        const submitBtn = document.getElementById('submitBtn');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                if (window.lucide) lucide.createIcons();
            });
        }

        function showError(input, message) {
            input.classList.add('border-rose-500', 'ring-1', 'ring-rose-500', 'anim-shake');
            const group = input.closest('.field-group');
            const icon = group.querySelector('.input-prefix-icon');
            if (icon) icon.classList.add('text-rose-500');
            const existing = group.querySelector('.field-error-msg');
            if (existing) existing.remove();
            const p = document.createElement('p');
            p.className = 'field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1';
            p.innerHTML = `<svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${message}</span>`;
            group.appendChild(p);
            setTimeout(() => input.classList.remove('anim-shake'), 320);
        }

        function clearError(input) {
            input.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');
            const group = input.closest('.field-group');
            const icon = group.querySelector('.input-prefix-icon');
            if (icon) icon.classList.remove('text-rose-500');
            const existing = group.querySelector('.field-error-msg');
            if (existing) existing.remove();
        }

        [idUserInput, passwordInput].forEach(function (el) {
            if (el) {
                el.addEventListener('input', function () {
                    clearError(el);
                });
            }
        });

        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                let firstInvalid = null;

                if (!idUserInput.value.trim()) {
                    showError(idUserInput, 'Username atau email wajib diisi.');
                    firstInvalid = firstInvalid || idUserInput;
                }
                if (!passwordInput.value) {
                    showError(passwordInput, 'Password wajib diisi.');
                    firstInvalid = firstInvalid || passwordInput;
                }

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    return false;
                }

                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed', 'pointer-events-none');
                submitBtn.innerHTML = `
                    <svg class="animate-spin h-4 w-4 text-white shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses...</span>
                `;
            });
        }
    });
</script>
@endsection
