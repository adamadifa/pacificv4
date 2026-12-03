@extends('layouts.app')
@section('titlepage', 'Insentif OM')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Worksheet OM</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Insentif OM</span>
    </div>
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <!-- Clean Header Strip -->
        <div class="px-4 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#284c9a]/10 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center shrink-0">
                <i data-lucide="award" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">Laporan Insentif OM</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Cetak atau export laporan perhitungan insentif Operation Manager.</p>
            </div>
        </div>

        <form action="{{ route('laporanmarketing.cetakinsentifom') }}" method="POST" target="_blank" id="formInsentifom" class="p-4 space-y-3" novalidate>
            @csrf

            @hasanyrole($roles_show_cabang)
                <div class="field-group">
                    <label for="kode_cabang_insentifom" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Cabang
                    </label>
                    <div class="relative">
                        <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-20 transition-colors">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang" id="kode_cabang_insentifom" class="select2Kodecabang w-full">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabang as $c)
                                <option value="{{ $c->kode_cabang }}">{{ textUpperCase($c->nama_cabang) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endhasanyrole

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                <div class="field-group">
                    <label for="bulan_insentifom" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Bulan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="bulan" id="bulan_insentifom"
                                class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                            <option value="">Pilih Bulan</option>
                            @foreach ($list_bulan as $d)
                                <option value="{{ $d['kode_bulan'] }}">{{ $d['nama_bulan'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field-group">
                    <label for="tahun_insentifom" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Tahun <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                            <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="tahun" id="tahun_insentifom"
                                class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                            <option value="">Pilih Tahun</option>
                            @for ($t = $start_year; $t <= date('Y'); $t++)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            <div class="field-group">
                <label for="format_insentifom" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Format Laporan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="format" id="format_insentifom"
                            class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                        <option value="">Pilih Format</option>
                        <option value="standar">Format Standar</option>
                        <option value="perjuli2026">Format Per Juli 2026</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-end gap-2">
                <button type="submit" name="submitButton" id="submitButtonlhp"
                        class="inline-flex items-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak</span>
                </button>
                <button type="submit" name="exportButton" value="1" id="exportButtonlhp"
                        class="inline-flex items-center gap-1.5 h-[36px] px-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export Excel</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        const $form = $('#formInsentifom');

        if ($.fn.select2 && $form.find('#kode_cabang_insentifom').length) {
            $form.find('#kode_cabang_insentifom').select2({
                placeholder: 'Semua Cabang',
                allowClear: true,
                width: '100%',
                dropdownParent: $(document.body)
            });
        }

        function setFieldError($field, message) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
            $field.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $group.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>${message}</span>
                </p>
            `);
        }

        function clearFieldError($field) {
            const $group = $field.closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $field.removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
        }

        $form.find('select, input').on('input change select2:select', function() {
            clearFieldError($(this));
        });

        $form.on('click', 'button[type="submit"]', function() {
            const $btn = $(this);
            $form.find('input.v2-submitter-hidden').remove();
            if ($btn.attr('name')) {
                $('<input>', {
                    type: 'hidden',
                    class: 'v2-submitter-hidden',
                    name: $btn.attr('name'),
                    value: $btn.val() || '1'
                }).appendTo($form);
            }
        });

        $form.on('submit', function(e) {
            let firstInvalid = null;

            const checks = [
                { selector: '#bulan_insentifom', msg: 'Bulan wajib dipilih.' },
                { selector: '#tahun_insentifom', msg: 'Tahun wajib dipilih.' },
                { selector: '#format_insentifom', msg: 'Format laporan wajib dipilih.' }
            ];

            checks.forEach(({ selector, msg }) => {
                const $el = $form.find(selector);
                if (!$el.val()) {
                    setFieldError($el, msg);
                    if (!firstInvalid) firstInvalid = $el;
                } else {
                    clearFieldError($el);
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.trigger('focus');
                return false;
            }

            const $btnSubmit = $form.find('#submitButtonlhp');
            const $btnExport = $form.find('#exportButtonlhp');
            const isExport = $form.find('input.v2-submitter-hidden[name="exportButton"]').length > 0;
            const origSubmit = $btnSubmit.html();
            const origExport = $btnExport.html();

            $btnSubmit.prop('disabled', true).addClass('opacity-75 pointer-events-none');
            $btnExport.prop('disabled', true).addClass('opacity-75 pointer-events-none');

            const spinnerSvg = `
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
            `;

            if (isExport) {
                $btnExport.html(`${spinnerSvg}<span>Mengexport...</span>`);
            } else {
                $btnSubmit.html(`${spinnerSvg}<span>Mencetak...</span>`);
            }

            setTimeout(function() {
                $btnSubmit.prop('disabled', false).removeClass('opacity-75 pointer-events-none').html(origSubmit);
                $btnExport.prop('disabled', false).removeClass('opacity-75 pointer-events-none').html(origExport);
                $form.find('input.v2-submitter-hidden').remove();
                if (typeof lucide !== 'undefined') lucide.createIcons();
            }, 2500);
        });
    });
</script>
@endpush
