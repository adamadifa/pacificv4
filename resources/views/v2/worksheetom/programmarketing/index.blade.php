@extends('layouts.app')
@section('titlepage', 'Program Marketing')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Program Marketing</span>
    </div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <!-- Header Info -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Program Marketing</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pilih periode tahun untuk melihat dan mengelola program ikatan marketing.</p>
        </div>
    </div>

    <!-- Year Selector Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
        <!-- 2025 Card -->
        <a href="{{ route('ajuanprogramikatan.index') }}"
           class="group relative rounded-xl overflow-hidden bg-[#284c9a] text-white shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 p-6 sm:p-8 flex flex-col items-center justify-center text-center min-h-[230px]">
            <!-- Geometric Ornament -->
            <svg class="absolute -right-8 -top-8 w-44 h-44 text-white/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="20" />
                <circle cx="100" cy="100" r="48" stroke="currentColor" stroke-width="12" />
            </svg>
            <i data-lucide="calendar-days" class="absolute -left-4 -bottom-4 w-28 h-28 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>

            <div class="relative z-10 flex flex-col items-center">
                <div class="w-12 h-12 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center mb-3.5 group-hover:scale-105 transition-transform">
                    <i data-lucide="calendar" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-4xl sm:text-5xl font-black font-mono-num tracking-tight text-white">2025</span>
                <p class="text-xs sm:text-sm text-white/80 font-medium mt-1.5 mb-5">Program Marketing Tahun 2025</p>
                <span class="inline-flex items-center gap-1.5 h-[36px] px-5 rounded-lg bg-white text-[#284c9a] text-xs font-bold shadow-xs group-hover:bg-blue-50 transition">
                    <span>Lihat Program</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                </span>
            </div>
        </a>

        <!-- 2026 Card -->
        <a href="{{ route('programikatan2026.index') }}"
           class="group relative rounded-xl overflow-hidden bg-emerald-600 text-white shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 p-6 sm:p-8 flex flex-col items-center justify-center text-center min-h-[230px]">
            <!-- Geometric Ornament -->
            <svg class="absolute -right-8 -top-8 w-44 h-44 text-white/[0.07] pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="20" />
                <circle cx="100" cy="100" r="48" stroke="currentColor" stroke-width="12" />
            </svg>
            <i data-lucide="calendar-check-2" class="absolute -left-4 -bottom-4 w-28 h-28 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>

            <div class="relative z-10 flex flex-col items-center">
                <div class="w-12 h-12 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center mb-3.5 group-hover:scale-105 transition-transform">
                    <i data-lucide="calendar-check" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-4xl sm:text-5xl font-black font-mono-num tracking-tight text-white">2026</span>
                <p class="text-xs sm:text-sm text-white/85 font-medium mt-1.5 mb-5">Program Marketing Tahun 2026</p>
                <span class="inline-flex items-center gap-1.5 h-[36px] px-5 rounded-lg bg-white text-emerald-700 text-xs font-bold shadow-xs group-hover:bg-emerald-50 transition">
                    <span>Lihat Program</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                </span>
            </div>
        </a>

        <!-- 2027 Card -->
        <a href="{{ route('programikatan2027.index') }}"
           class="group relative rounded-xl overflow-hidden bg-indigo-700 text-white shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 p-6 sm:p-8 flex flex-col items-center justify-center text-center min-h-[230px]">
            <!-- Geometric Ornament -->
            <svg class="absolute -right-8 -top-8 w-44 h-44 text-white/[0.07] pointer-events-none" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="85" stroke="currentColor" stroke-width="20" />
                <circle cx="100" cy="100" r="48" stroke="currentColor" stroke-width="12" />
            </svg>
            <i data-lucide="award" class="absolute -left-4 -bottom-4 w-28 h-28 text-white/[0.08] group-hover:text-white/[0.14] transition-colors pointer-events-none"></i>

            <div class="relative z-10 flex flex-col items-center">
                <div class="w-12 h-12 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center mb-3.5 group-hover:scale-105 transition-transform">
                    <i data-lucide="award" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-4xl sm:text-5xl font-black font-mono-num tracking-tight text-white">2027</span>
                <p class="text-xs sm:text-sm text-white/85 font-medium mt-1.5 mb-5">Program Marketing Tahun 2027</p>
                <span class="inline-flex items-center gap-1.5 h-[36px] px-5 rounded-lg bg-white text-indigo-700 text-xs font-bold shadow-xs group-hover:bg-indigo-50 transition">
                    <span>Lihat Program</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                </span>
            </div>
        </a>
    </div>
</div>
@endsection
