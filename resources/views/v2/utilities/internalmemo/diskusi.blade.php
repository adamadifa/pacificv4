<div class="space-y-3">
    <div id="chatBoxDiskusi" class="max-h-[380px] overflow-y-auto space-y-2.5 p-3 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/40">
        @forelse ($chats as $chat)
            @php $isMe = $chat->user_id == auth()->id(); @endphp
            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-0.5 px-1">
                    {{ $chat->user_name }}
                </span>
                <div class="max-w-[85%] px-3 py-2 rounded-lg text-xs leading-relaxed shadow-2xs {{ $isMe ? 'bg-[#284c9a] text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-800' }}">
                    {{ $chat->message }}
                </div>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 px-1">
                    {{ \Carbon\Carbon::parse($chat->created_at)->diffForHumans() }}
                </span>
            </div>
        @empty
            <div class="py-8 text-center text-xs text-slate-400 dark:text-slate-500">
                Belum ada diskusi pada internal memo ini.
            </div>
        @endforelse
    </div>

    <form id="formDiskusi" class="space-y-2" novalidate>
        @csrf
        <div class="field-group">
            <label for="message_diskusi" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                Pesan / Pertanyaan <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="field-icon absolute top-2.5 left-0 pl-3 flex items-start pointer-events-none text-slate-400 z-10 transition-colors">
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                </div>
                <textarea name="message" id="message_diskusi" rows="2" placeholder="Tuliskan alasan / pertanyaan..."
                          class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-[#284c9a] focus:ring-1 focus:ring-[#284c9a]/20 transition"></textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2">
            <button type="button" data-close-modal="mdlBelumPaham"
                    class="h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition cursor-pointer">
                Tutup
            </button>
            <button type="submit" id="btnKirimDiskusi"
                    class="inline-flex items-center gap-1.5 h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                <span>Kirim</span>
            </button>
        </div>
    </form>
</div>

<script>
    $(function() {
        const box = document.getElementById('chatBoxDiskusi');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }

        const $form = $('#formDiskusi');
        const $msg = $form.find('#message_diskusi');

        $msg.on('input change', function() {
            const $group = $(this).closest('.field-group');
            $group.find('.field-error-msg').remove();
            $group.find('.field-icon').removeClass('text-rose-500').addClass('text-slate-400');
            $(this).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
        });

        $form.on('submit', function(e) {
            e.preventDefault();
            if ($.trim($msg.val()) === '') {
                const $group = $msg.closest('.field-group');
                $group.find('.field-error-msg').remove();
                $group.find('.field-icon').removeClass('text-slate-400').addClass('text-rose-500');
                $msg.addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
                $group.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Pesan diskusi wajib diisi.</span>
                    </p>
                `);
                $msg.focus();
                return false;
            }

            const $btn = $form.find('#btnKirimDiskusi');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none');
            $btn.html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span>Mengirim...</span>
            `);

            $.post('/internalmemo/{{ $id }}/diskusi', $form.serialize(), function() {
                $('#loadBelumPaham').load('/internalmemo/{{ $id }}/diskusi', function() {
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                });
            });
        });
    });
</script>
