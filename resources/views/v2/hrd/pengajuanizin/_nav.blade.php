@if (auth()->user()->hasAnyPermission(['izinabsen.index', 'izinkeluar.index', 'izinpulang.index', 'izinterlambat.index', 'izinsakit.index', 'izincuti.index', 'izindinas.index', 'izinkoreksi.index']))
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-2 shadow-2xs overflow-x-auto">
        <div class="inline-flex items-center gap-1.5 whitespace-nowrap min-w-full">
            @can('izinabsen.index')
                @php $active = request()->is(['izinabsen', 'izinabsen/*']); @endphp
                <a href="{{ route('izinabsen.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>Izin Absen</span>
                    @if (!empty($notifikasi_izinabsen))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinabsen }}</span>
                    @endif
                </a>
            @endcan

            @can('izinkeluar.index')
                @php $active = request()->is(['izinkeluar', 'izinkeluar/*']); @endphp
                <a href="{{ route('izinkeluar.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Izin Keluar</span>
                    @if (!empty($notifikasi_izinkeluar))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinkeluar }}</span>
                    @endif
                </a>
            @endcan

            @can('izinpulang.index')
                @php $active = request()->is(['izinpulang', 'izinpulang/*']); @endphp
                <a href="{{ route('izinpulang.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="home" class="w-3.5 h-3.5"></i>
                    <span>Izin Pulang</span>
                    @if (!empty($notifikasi_izinpulang))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinpulang }}</span>
                    @endif
                </a>
            @endcan

            @can('izinterlambat.index')
                @php $active = request()->is(['izinterlambat', 'izinterlambat/*']); @endphp
                <a href="{{ route('izinterlambat.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    <span>Izin Terlambat</span>
                    @if (!empty($notifikasi_izinterlambat))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinterlambat }}</span>
                    @endif
                </a>
            @endcan

            @can('izinsakit.index')
                @php $active = request()->is(['izinsakit', 'izinsakit/*']); @endphp
                <a href="{{ route('izinsakit.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="heart-pulse" class="w-3.5 h-3.5"></i>
                    <span>Izin Sakit</span>
                    @if (!empty($notifikasi_izinsakit))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinsakit }}</span>
                    @endif
                </a>
            @endcan

            @can('izincuti.index')
                @php $active = request()->is(['izincuti', 'izincuti/*']); @endphp
                <a href="{{ route('izincuti.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                    <span>Izin Cuti</span>
                    @if (!empty($notifikasi_izincuti))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izincuti }}</span>
                    @endif
                </a>
            @endcan

            @can('izindinas.index')
                @php $active = request()->is(['izindinas', 'izindinas/*']); @endphp
                <a href="{{ route('izindinas.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                    <span>Perjalanan Dinas</span>
                    @if (!empty($notifikasi_izindinas))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izindinas }}</span>
                    @endif
                </a>
            @endcan

            @can('izinkoreksi.index')
                @php $active = request()->is(['izinkoreksi', 'izinkoreksi/*']); @endphp
                <a href="{{ route('izinkoreksi.index') }}"
                    class="h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition {{ $active ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="edit" class="w-3.5 h-3.5"></i>
                    <span>Izin Koreksi</span>
                    @if (!empty($notifikasi_izinkoreksi))
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#284c9a]' : 'bg-rose-500 text-white' }}">{{ $notifikasi_izinkoreksi }}</span>
                    @endif
                </a>
            @endcan

            @can('pengajuanizin.config.index')
                @php $active = request()->is(['pengajuanizin/config', 'pengajuanizin/config/*']); @endphp
                <a href="{{ route('pengajuanizinconfig.index') }}"
                    class="ml-auto h-[34px] px-3 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 border transition {{ $active ? 'bg-[#284c9a] text-white border-[#284c9a] shadow-xs' : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="settings-2" class="w-3.5 h-3.5"></i>
                    <span>Config Approval</span>
                </a>
            @endcan
        </div>
    </div>

    @if (auth()->user()->hasRole('super admin'))
        <div id="modalEditPosisiIzin" class="fixed inset-0 z-50 hidden" style="z-index: 9990;">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4 overflow-y-auto">
                <div class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200/80 dark:border-slate-800 transform transition-all duration-150 my-auto">
                    <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 rounded-t-xl">
                        <div class="flex items-center gap-2">
                            <i data-lucide="arrow-right-left" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                            <h5 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pindah Posisi Ajuan</h5>
                        </div>
                        <button type="button" onclick="closeModalEditPosisiIzin()"
                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div id="modalEditPosisiIzinBody" class="p-4 sm:p-5"></div>
                </div>
            </div>
        </div>
        <script>
            function openEditPosisiIzin(jenis, kodeEnc) {
                const $m = $('#modalEditPosisiIzin');
                if (!$m.parent().is('body')) {
                    $m.appendTo('body');
                }
                $('#modalEditPosisiIzinBody').html('<div class="py-8 text-center text-xs text-slate-400">Memuat...</div>');
                $m.removeClass('hidden');
                $('#modalEditPosisiIzinBody').load(`/pengajuanizin/editposisi/${jenis}/${kodeEnc}`, function(response, status, xhr) {
                    if (status === 'error') {
                        $('#modalEditPosisiIzinBody').html(`<div class="py-6 text-center text-xs text-rose-600 font-semibold">Gagal memuat form (${xhr.status}).</div>`);
                        return;
                    }
                    if (window.lucide) lucide.createIcons();
                });
            }
            function closeModalEditPosisiIzin() {
                $('#modalEditPosisiIzin').addClass('hidden');
                $('#modalEditPosisiIzinBody').empty();
            }
        </script>
    @endif
@endif
