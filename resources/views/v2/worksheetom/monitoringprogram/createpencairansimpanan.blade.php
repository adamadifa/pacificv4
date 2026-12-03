@php
    $saldo = ($simpanan->total_reward ?? 0) - ($simpanan->total_pencairan ?? 0);
@endphp

<form action="{{ route('monitoringprogram.storepencairansimpanan', Crypt::encrypt($simpanan->kode_pelanggan)) }}"
      method="POST" id="formPencairansimpanan" class="space-y-3" novalidate>
    @csrf

    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-40 text-white/[0.06] pointer-events-none" viewBox="0 0 180 120" fill="none">
            <circle cx="160" cy="20" r="80" stroke="currentColor" stroke-width="24"/>
        </svg>
        <div class="relative grid grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Pelanggan</div>
                <div class="text-xs font-black mt-0.5 truncate">{{ $simpanan->nama_pelanggan }}</div>
                <div class="text-[11px] text-white/75 font-mono-num mt-0.5">{{ $simpanan->kode_pelanggan }} &bull; {{ $simpanan->nama_salesman }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Saldo Tersedia</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($saldo) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Minimal pencairan Rp 100.000</div>
            </div>
        </div>
    </div>

    <div class="field-group">
        <label for="jumlah_pencairan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Jumlah Pencairan <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
            </div>
            <input type="text" name="jumlah" id="jumlah_pencairan_create" placeholder="0"
                   class="money w-full h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold font-mono-num text-right text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
        </div>
    </div>

    <div class="field-group">
        <label for="metode_pembayaran_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            Metode Pembayaran <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <div class="field-icon absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 z-10 transition-colors">
                <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
            </div>
            <select name="metode_pembayaran" id="metode_pembayaran_create"
                    class="w-full h-[36px] pl-9 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition">
                <option value="">Pilih Metode Pembayaran</option>
                <option value="TN">Tunai</option>
                <option value="TF">Transfer</option>
            </select>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modal"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Batal
        </button>
        <button type="submit" id="btnSimpanPencairan"
                class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
            <span>Submit</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formPencairansimpanan');
        const saldoTersedia = Number("{{ $saldo }}");

        if ($.fn.maskMoney) {
            $form.find('.money').maskMoney({
                thousands: '.',
                decimal: ',',
                precision: 0,
                allowZero: false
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

        $form.find('input, select').on('input change', function() {
            clearFieldError($(this));
        });

        $form.on('submit', function(e) {
            const $jumlah = $form.find('#jumlah_pencairan_create');
            const $metode = $form.find('#metode_pembayaran_create');
            const rawJumlah = ($jumlah.val() || '').toString().trim();
            const numericJumlah = Number(rawJumlah.replace(/\./g, '').replace(/,/g, '')) || 0;
            let firstInvalid = null;

            if (!rawJumlah || numericJumlah <= 0) {
                setFieldError($jumlah, 'Jumlah pencairan wajib diisi.');
                firstInvalid = firstInvalid || $jumlah;
            } else if (numericJumlah < 100000) {
                setFieldError($jumlah, 'Pencairan minimal Rp 100.000.');
                firstInvalid = firstInvalid || $jumlah;
            } else if (numericJumlah > saldoTersedia) {
                setFieldError($jumlah, 'Jumlah pencairan melebihi saldo tersedia.');
                firstInvalid = firstInvalid || $jumlah;
            } else {
                clearFieldError($jumlah);
            }

            if (!$metode.val()) {
                setFieldError($metode, 'Metode pembayaran wajib dipilih.');
                firstInvalid = firstInvalid || $metode;
            } else {
                clearFieldError($metode);
            }

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.trigger('focus');
                return false;
            }

            const $btn = $form.find('#btnSimpanPencairan');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span>Memproses...</span>
            `);
        });
    });
</script>
