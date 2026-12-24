@extends('v2.layouts.app')
@section('titlepage', 'Harga HPP')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Accounting</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Harga HPP</span>
    </div>
@endsection

@section('content')
<div class="space-y-3.5 w-full max-w-4xl">

    <!-- PAGE TITLE & SEGMENTED NAVIGATION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Harga HPP</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Manajemen data Harga Pokok Penjualan (HPP) per periode.</p>
        </div>

        @if (auth()->user()->hasAnyPermission(['hpp.index', 'hargaawalhpp.index']))
            <div class="inline-flex items-center p-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 w-fit">
                @can('hpp.index')
                    <a href="{{ route('hpp.index') }}"
                        class="h-[30px] px-3 rounded-md text-xs font-bold inline-flex items-center gap-1.5 transition {{ request()->is('hpp') ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900' }}">
                        <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        <span>Harga HPP</span>
                    </a>
                @endcan
                @can('hargaawalhpp.index')
                    <a href="{{ route('hargaawalhpp.index') }}"
                        class="h-[30px] px-3 rounded-md text-xs font-bold inline-flex items-center gap-1.5 transition {{ request()->is('hargaawalhpp') ? 'bg-[#284c9a] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900' }}">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        <span>Harga Awal</span>
                    </a>
                @endcan
            </div>
        @endif
    </div>

    <!-- FILTER BAR (NO-LABEL V2) -->
    <form action="{{ URL::current() }}" method="GET"
        class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 shadow-2xs">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
                <select name="bulan" id="bulan_search"
                    class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                    <option value="">Semua Bulan</option>
                    @foreach ($list_bulan as $d)
                        <option value="{{ $d['kode_bulan'] }}" @selected(request('bulan') == $d['kode_bulan'])>
                            {{ $d['nama_bulan'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                </div>
                <select name="tahun" id="tahun_search"
                    class="w-full h-[36px] pl-8 pr-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#284c9a] focus:ring-2 focus:ring-[#284c9a]/15 transition">
                    <option value="">Pilih Tahun</option>
                    @for ($t = $start_year; $t <= date('Y'); $t++)
                        <option value="{{ $t }}"
                            @if (!empty(request('tahun'))) @selected(request('tahun') == $t)
                            @else @selected(date('Y') == $t) @endif>
                            {{ $t }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                    class="w-full h-[36px] px-3 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
            </div>
        </div>
    </form>

    <!-- DATA TABLE CARD (V2 COMPACT ~36PX) -->
    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xs overflow-hidden">
        <div class="px-3.5 py-2 bg-[#284c9a] flex items-center justify-between gap-2 text-white">
            <div class="flex items-center gap-2">
                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-blue-200"></i>
                <h5 class="text-xs font-bold text-white uppercase tracking-wider">Data Harga HPP</h5>
                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[10px] font-bold font-mono-num text-white">
                    {{ $hpp->count() }} Periode
                </span>
            </div>
            @can('hpp.create')
                <button type="button" id="btnCreateHpp"
                    class="h-[28px] px-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Input Harga HPP</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90">
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider w-12 text-center">No</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Kode HPP</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider">Bulan</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-center">Tahun</th>
                        <th class="py-2 px-3 text-[11px] font-bold uppercase tracking-wider text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($hpp as $d)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-1.5 px-3 font-bold font-mono-num text-[#284c9a] dark:text-blue-400">{{ $d->kode_hpp }}</td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100">{{ $nama_bulan[$d->bulan] ?? ($namabulan[$d->bulan] ?? $d->bulan) }}</td>
                            <td class="py-1.5 px-3 text-center font-mono-num text-slate-600 dark:text-slate-300">{{ $d->tahun }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @can('hpp.edit')
                                        <button type="button" kode_hpp="{{ Crypt::encrypt($d->kode_hpp) }}"
                                            class="btnEditHpp w-6 h-6 rounded-md bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white border border-amber-200/80 flex items-center justify-center transition cursor-pointer"
                                            title="Edit">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>
                                    @endcan
                                    @can('hpp.show')
                                        <button type="button" kode_hpp="{{ Crypt::encrypt($d->kode_hpp) }}"
                                            class="btnShowHpp w-6 h-6 rounded-md bg-blue-50 text-[#284c9a] hover:bg-[#284c9a] hover:text-white border border-blue-200/80 flex items-center justify-center transition cursor-pointer"
                                            title="Lihat Detail">
                                            <i data-lucide="eye" class="w-3 h-3"></i>
                                        </button>
                                    @endcan
                                    @can('hpp.delete')
                                        <form method="POST" class="inline-flex m-0 p-0 deleteform"
                                            action="{{ route('hpp.delete', Crypt::encrypt($d->kode_hpp)) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="delete-confirm w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white border border-rose-200/80 flex items-center justify-center transition cursor-pointer"
                                                title="Hapus">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-1">
                                    <i data-lucide="database" class="w-8 h-8 stroke-1 text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs font-semibold">Tidak ada data HPP ditemukan</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL HPP (STATIC BACKDROP, CLEAN HEADER V2) -->
<div id="modalHppV2" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
    <div class="w-full max-w-2xl rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl overflow-hidden my-6">
        <div class="px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="tag" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h3 id="modalHppV2Title" class="text-sm font-bold text-slate-800 dark:text-slate-100">Harga HPP</h3>
            </div>
            <button type="button" class="btn-close-hpp-modal w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div id="loadModalHppV2" class="p-4"></div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        const $modal = $('#modalHppV2');
        const $body = $('#loadModalHppV2');
        const $title = $('#modalHppV2Title');

        function openModal(title, url) {
            $title.text(title);
            $body.html('<div class="py-10 text-center text-xs text-slate-400">Memuat data...</div>');
            $modal.removeClass('hidden').addClass('flex');
            $body.load(url, function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        }

        $(document).on('click', '.btn-close-hpp-modal', function() {
            $modal.addClass('hidden').removeClass('flex');
        });

        $('#btnCreateHpp').on('click', function(e) {
            e.preventDefault();
            openModal('Input Harga HPP', '/hpp/create');
        });

        $(document).on('click', '.btnEditHpp', function(e) {
            e.preventDefault();
            openModal('Edit Harga HPP', '/hpp/' + $(this).attr('kode_hpp') + '/edit');
        });

        $(document).on('click', '.btnShowHpp', function(e) {
            e.preventDefault();
            openModal('Detail Harga HPP', '/hpp/' + $(this).attr('kode_hpp') + '/show');
        });

        $(document).on('click', '.delete-confirm', function(event) {
            var form = $(this).closest('form');
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda Yakin Ingin Menghapus Data Ini?',
                text: 'Jika dihapus maka data akan hilang permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
