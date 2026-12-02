@extends('layouts.guest')

@section('content')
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

    <!-- PWA Install Prompt Banner (V2 Mobile) -->
    <div id="pwa-install-prompt" class="fixed bottom-0 left-0 right-0 z-50 p-3.5 transform translate-y-full transition-all duration-300 ease-out hidden">
        <div class="max-w-md mx-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl p-4 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#284c9a] text-white flex items-center justify-center shrink-0 shadow-xs">
                    <i data-lucide="smartphone" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="text-xs font-extrabold text-slate-900 dark:text-white leading-tight">Install Aplikasi Portal MP</h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug">Akses lebih cepat langsung dari layar utama HP Anda.</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="pwa-btn-cancel"
                    class="flex-1 h-[36px] rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                    Nanti
                </button>
                <button type="button" id="pwa-btn-install"
                    class="flex-1 h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Install Sekarang</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) lucide.createIcons();

        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const loginForm = document.getElementById('loginForm');
        const idUserInput = document.getElementById('id_user');
        const submitBtn = document.getElementById('submitBtn');

        if (toggleBtn && passwordInput && eyeIcon) {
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

        // Register Service Worker & PWA Install Prompt
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        }

        let deferredPrompt = null;
        const pwaPrompt = document.getElementById('pwa-install-prompt');
        const btnInstall = document.getElementById('pwa-btn-install');
        const btnCancel = document.getElementById('pwa-btn-cancel');

        function hidePwaPrompt() {
            if (!pwaPrompt) return;
            pwaPrompt.classList.add('translate-y-full');
            setTimeout(() => pwaPrompt.classList.add('hidden'), 300);
        }

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            if (pwaPrompt && !sessionStorage.getItem('pwa-prompt-dismissed')) {
                pwaPrompt.classList.remove('hidden');
                setTimeout(() => pwaPrompt.classList.remove('translate-y-full'), 50);
            }
        });

        if (btnInstall) {
            btnInstall.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                hidePwaPrompt();
            });
        }

        if (btnCancel) {
            btnCancel.addEventListener('click', function () {
                sessionStorage.setItem('pwa-prompt-dismissed', 'true');
                hidePwaPrompt();
            });
        }

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            hidePwaPrompt();
        });
    });
</script>
@endsection
