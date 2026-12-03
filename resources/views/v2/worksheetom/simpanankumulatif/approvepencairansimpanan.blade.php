@php
    $jumlah = $pencairansimpanan->jumlah ?? 0;
@endphp

<form action="{{ route('pencairanprogram.storeapprovepencairansimpanan', Crypt::encrypt($pencairansimpanan->kode_pencairan)) }}"
      method="POST" id="formPencairanpencairansimpanan" class="space-y-3">
    @csrf

    <!-- Pacific Navy Summary Strip -->
    <div class="relative bg-[#284c9a] rounded-xl overflow-hidden shadow-xs text-white">
        <svg class="absolute right-0 top-0 h-full w-40 text-white/[0.06] pointer-events-none" viewBox="0 0 180 120" fill="none">
            <circle cx="160" cy="20" r="80" stroke="currentColor" stroke-width="24"/>
        </svg>
        <div class="relative grid grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Pelanggan</div>
                <div class="text-xs font-black mt-0.5 truncate">{{ $pencairansimpanan->nama_pelanggan }}</div>
                <div class="text-[11px] text-white/75 font-mono-num mt-0.5">{{ $pencairansimpanan->kode_pelanggan }} &bull; {{ $pencairansimpanan->nama_salesman }}</div>
            </div>
            <div class="p-3">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/65">Jumlah Pencairan</div>
                <div class="text-sm font-black font-mono-num mt-0.5">Rp {{ formatAngka($jumlah) }}</div>
                <div class="text-[11px] text-white/75 mt-0.5">Simpanan Kumulatif</div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" data-close-modal="modalApprove"
                class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
            Tutup
        </button>
        <button type="submit" name="cancel" value="1"
                class="btnApproveSimpanan inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
            <span>Batalkan</span>
        </button>
        <button type="submit" name="approve" value="1"
                class="btnApproveSimpanan inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
            <span>Approve</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formPencairanpencairansimpanan');
        let clickedButton = null;

        $form.find('.btnApproveSimpanan').on('click', function() {
            clickedButton = $(this);
        });

        $form.on('submit', function() {
            if (clickedButton && clickedButton.attr('name')) {
                $form.find('input.dynamic-action-input').remove();
                $('<input>', {
                    type: 'hidden',
                    class: 'dynamic-action-input',
                    name: clickedButton.attr('name'),
                    value: clickedButton.val()
                }).appendTo($form);
            }

            $form.find('.btnApproveSimpanan').prop('disabled', true)
                .addClass('opacity-75 cursor-not-allowed pointer-events-none');

            if (clickedButton) {
                clickedButton.html(`
                    <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Memproses...</span>
                `);
            }
        });
    });
</script>
