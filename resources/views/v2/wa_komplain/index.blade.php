@extends('layouts.app')
@section('titlepage', 'Customer Service WA AI')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-[#284c9a] transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">CS AI</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-[#284c9a] dark:text-blue-400 font-bold">Komplain Pelanggan WA</span>
    </div>
@endsection

@section('content')
<div class="space-y-4">
    <!-- COMPACT NO-LABEL FILTER BAR -->
    <form action="{{ route('wa-komplain.index') }}" method="GET">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
            <div class="lg:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </div>
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full h-[36px] pl-8 pr-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]" placeholder="Cari komplain, nama, nomor WA...">
            </div>

            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                </div>
                <select name="status" class="w-full h-[36px] pl-8 pr-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a]">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="lg:col-span-3 relative select2-icon-wrapper">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-20 text-slate-400">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                </div>
                <select name="kode_cabang" id="kode_cabang_wakomplain" class="select2CabangWa w-full" data-placeholder="Semua Cabang">
                    <option value="">Semua Cabang</option>
                    @foreach ($cabangs as $c)
                        <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <button type="submit" class="w-full h-[36px] rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Filter</span>
                </button>
            </div>
        </div>
    </form>

    <!-- DATA TABLE CARD -->
    @php $totalKomplain = method_exists($komplains, 'total') ? $komplains->total() : $komplains->count(); @endphp
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="px-3.5 py-2 bg-[#284c9a] text-white flex items-center justify-between gap-2 flex-wrap">
            <div class="flex items-center gap-2">
                <i data-lucide="message-circle" class="w-3.5 h-3.5 text-blue-200"></i>
                <h2 class="text-xs font-bold text-white uppercase tracking-wider">Komplain Pelanggan WhatsApp AI</h2>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md bg-white/15 text-white text-[11px] font-bold font-mono-num">{{ $totalKomplain }} Data</span>
                @can('wakomplain.update')
                    <button type="button" id="btnInputManualWaKomplain"
                        class="inline-flex items-center gap-1.5 h-[28px] px-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Input Manual</span>
                    </button>
                @endcan
            </div>
        </div>

        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full text-left border-collapse text-xs font-sans whitespace-nowrap">
                <thead>
                    <tr class="bg-[#1e3a78] text-white/90">
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">No. Komplain</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">Tanggal</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">Kode Pelanggan</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">Nama Pelanggan</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">No. WhatsApp</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px]">Cabang</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px] text-center">Kategori (AI)</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px] text-center">Status</th>
                        <th class="py-2 px-3 font-bold uppercase tracking-wider text-[11px] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse ($komplains as $k)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="py-1.5 px-3 font-mono-num font-bold text-[#284c9a] dark:text-blue-400">{{ $k->no_komplain }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $k->tanggal_komplain->format('d-m-Y') }}</td>
                            <td class="py-1.5 px-3">
                                @if ($k->kode_pelanggan)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-sky-50 dark:bg-sky-950/50 text-sky-700 dark:text-sky-400 font-mono-num font-bold text-[10px] border border-sky-200 dark:border-sky-900">{{ $k->kode_pelanggan }}</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-400 font-semibold text-[10px] border border-amber-200 dark:border-amber-900">Belum Terdaftar</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 font-semibold text-slate-800 dark:text-slate-100">{{ $k->nama_pelanggan }}</td>
                            <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-300">{{ $k->wa_number }}</td>
                            <td class="py-1.5 px-3 text-slate-700 dark:text-slate-200 font-medium">{{ $k->cabang ? $k->cabang->nama_cabang : '-' }}</td>
                            <td class="py-1.5 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-[10px] uppercase">{{ $k->kategori_ai ?? '-' }}</span>
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                @if ($k->status == 'baru')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 font-bold text-[10px] border border-rose-200 dark:border-rose-900">Baru</span>
                                @elseif ($k->status == 'diproses')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 font-bold text-[10px] border border-amber-200 dark:border-amber-900">Diproses</span>
                                @elseif ($k->status == 'selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 font-bold text-[10px] border border-emerald-200 dark:border-emerald-900">Selesai</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-[10px]">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('wa-komplain.show', $k->id) }}" class="w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/50 text-[#284c9a] dark:text-blue-400 hover:bg-[#284c9a] hover:text-white border border-blue-200/80 dark:border-blue-900 flex items-center justify-center transition" title="Lihat Detail">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-slate-400">
                                <div class="flex flex-col items-center gap-1.5">
                                    <i data-lucide="inbox" class="w-8 h-8 text-slate-300 dark:text-slate-700"></i>
                                    <span>Tidak ada data komplain ditemukan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($komplains->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $komplains->links('v2.components.pagination') }}
            </div>
        @endif
    </div>
</div>

@can('wakomplain.update')
<!-- MODAL INPUT MANUAL KOMPLAIN WA (STATIC BACKDROP) -->
<div id="modalCreateWaKomplain" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
    <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden my-6">
        <!-- Modal Header Bersih -->
        <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2">
                <i data-lucide="message-square-plus" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Input Manual Komplain Pelanggan</h4>
            </div>
            <button type="button" class="btn-close-wa-modal w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('wa-komplain.store') }}" method="POST" id="formCreateWaKomplain" class="p-4 space-y-2.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                <!-- Tanggal Komplain -->
                <div class="field-group">
                    <label for="tanggal_komplain_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Tanggal Komplain <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text" name="tanggal_komplain" id="tanggal_komplain_create" value="{{ date('Y-m-d') }}" readonly
                            class="flatpickr-date w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition cursor-pointer"
                            placeholder="Pilih Tanggal">
                    </div>
                </div>

                <!-- Status -->
                <div class="field-group">
                    <label for="status_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Status Awal
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="flag" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="status" id="status_create"
                            class="w-full h-[36px] pl-8 pr-8 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition appearance-none cursor-pointer">
                            <option value="baru" selected>Baru</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilih Pelanggan Terdaftar (Opsional) -->
            <div class="field-group">
                <label for="kode_pelanggan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Pelanggan Terdaftar (Opsional)
                </label>
                <div class="relative">
                    <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    </div>
                    <select name="kode_pelanggan" id="kode_pelanggan_create" class="select2PelangganWaCreate w-full" data-placeholder="Cari kode / nama pelanggan (opsional)...">
                        <option value=""></option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                <!-- Nama Pelanggan -->
                <div class="field-group">
                    <label for="nama_pelanggan_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Nama Pelanggan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan_create"
                            class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                            placeholder="Nama toko / pelanggan">
                    </div>
                </div>

                <!-- No. WhatsApp -->
                <div class="field-group">
                    <label for="wa_number_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        No. WhatsApp / Kontak <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text" name="wa_number" id="wa_number_create"
                            class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                            placeholder="Contoh: 081234567890">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                <!-- Cabang -->
                <div class="field-group">
                    <label for="kode_cabang_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Cabang
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang" id="kode_cabang_create" class="select2CabangWaCreate w-full" data-placeholder="Pilih Cabang (opsional)">
                            <option value="">Pilih Cabang (opsional)</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}">{{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kategori Komplain -->
                <div class="field-group">
                    <label for="kategori_ai_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                        Kategori Komplain
                    </label>
                    <div class="relative">
                        <div class="input-prefix-icon absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text" name="kategori_ai" id="kategori_ai_create"
                            class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                            placeholder="Contoh: Kualitas Produk, Pengiriman, Harga">
                    </div>
                </div>
            </div>

            <!-- Isi Komplain -->
            <div class="field-group">
                <label for="isi_komplain_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Isi Komplain <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="input-prefix-icon absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    </div>
                    <textarea name="isi_komplain" id="isi_komplain_create" rows="3"
                        class="w-full pl-8 pr-3 py-2 text-xs font-medium rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                        placeholder="Tuliskan detail keluhan / komplain pelanggan..."></textarea>
                </div>
            </div>

            <!-- Catatan CS / Admin -->
            <div class="field-group">
                <label for="catatan_cs_create" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                    Catatan Admin / CS (Opsional)
                </label>
                <div class="relative">
                    <div class="input-prefix-icon absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i>
                    </div>
                    <textarea name="catatan_cs" id="catatan_cs_create" rows="2"
                        class="w-full pl-8 pr-3 py-2 text-xs font-medium rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#284c9a]/20 focus:border-[#284c9a] transition"
                        placeholder="Catatan tindak lanjut admin (opsional)..."></textarea>
                </div>
            </div>

            <!-- Footer Actions (Right-Aligned) -->
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                <button type="button" class="btn-close-wa-modal h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btnSubmitWaKomplain"
                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                    <span>Simpan Komplain</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection

@push('myscript')
<script>
    $(function() {
        $('.select2CabangWa').select2({
            placeholder: 'Semua Cabang',
            allowClear: true
        });

        const $modalCreate = $("#modalCreateWaKomplain");
        const $formCreate = $("#formCreateWaKomplain");

        if ($modalCreate.length) {
            if (typeof flatpickr !== 'undefined') {
                $formCreate.find('.flatpickr-date').flatpickr({
                    dateFormat: 'Y-m-d',
                    allowInput: false,
                    locale: 'id'
                });
            }

            $formCreate.find('.select2CabangWaCreate').select2({
                placeholder: 'Pilih Cabang (opsional)',
                allowClear: true
            });

            $formCreate.find('.select2PelangganWaCreate').select2({
                placeholder: 'Cari kode / nama pelanggan (opsional)...',
                allowClear: true,
                ajax: {
                    url: "{{ route('wa-komplain.search-pelanggan') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return { q: params.term || '' };
                    },
                    processResults: function(data) {
                        return { results: data.results || [] };
                    }
                }
            }).on('select2:select', function(e) {
                const d = e.params.data || {};
                if (d.nama_pelanggan) {
                    $formCreate.find('#nama_pelanggan_create').val(d.nama_pelanggan).trigger('input');
                }
                if (d.no_hp) {
                    $formCreate.find('#wa_number_create').val(d.no_hp).trigger('input');
                }
                if (d.kode_cabang) {
                    $formCreate.find('#kode_cabang_create').val(d.kode_cabang).trigger('change');
                }
            });

            $("#btnInputManualWaKomplain").on("click", function() {
                $formCreate[0].reset();
                $formCreate.find('#tanggal_komplain_create').val("{{ date('Y-m-d') }}");
                $formCreate.find('#kode_pelanggan_create').val(null).trigger('change');
                $formCreate.find('#kode_cabang_create').val('').trigger('change');
                $formCreate.find('.field-error-msg').remove();
                $formCreate.find('.border-rose-500').removeClass('border-rose-500 ring-1 ring-rose-500');
                $formCreate.find('.input-prefix-icon').removeClass('text-rose-500').addClass('text-slate-400');

                $modalCreate.removeClass("hidden").addClass("flex");
                if (typeof lucide !== 'undefined') lucide.createIcons();
                setTimeout(() => $formCreate.find('#nama_pelanggan_create').focus(), 100);
            });

            $modalCreate.on("click", ".btn-close-wa-modal", function() {
                if ($.fn.select2) {
                    $formCreate.find('.select2-hidden-accessible').select2('close');
                }
                $modalCreate.addClass("hidden").removeClass("flex");
            });

            function clearFieldError($el) {
                const $group = $el.closest('.field-group');
                $el.removeClass('border-rose-500 ring-1 ring-rose-500');
                $group.find('.input-prefix-icon').removeClass('text-rose-500').addClass('text-slate-400');
                $group.find('.field-error-msg').remove();
            }

            function showFieldError($el, msg) {
                const $group = $el.closest('.field-group');
                clearFieldError($el);
                $el.addClass('border-rose-500 ring-1 ring-rose-500');
                $group.find('.input-prefix-icon').removeClass('text-slate-400').addClass('text-rose-500');
                $group.append(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>${msg}</span>
                    </p>
                `);
            }

            $formCreate.find('#tanggal_komplain_create, #nama_pelanggan_create, #wa_number_create, #isi_komplain_create').on('input change', function() {
                clearFieldError($(this));
            });

            $formCreate.on('submit', function(e) {
                let firstErrorEl = null;

                const requiredFields = [
                    { el: $formCreate.find('#tanggal_komplain_create'), msg: 'Tanggal komplain wajib diisi' },
                    { el: $formCreate.find('#nama_pelanggan_create'), msg: 'Nama pelanggan wajib diisi' },
                    { el: $formCreate.find('#wa_number_create'), msg: 'No. WhatsApp / kontak wajib diisi' },
                    { el: $formCreate.find('#isi_komplain_create'), msg: 'Isi komplain wajib diisi' },
                ];

                requiredFields.forEach(item => {
                    if (!$.trim(item.el.val() || '')) {
                        showFieldError(item.el, item.msg);
                        if (!firstErrorEl) firstErrorEl = item.el;
                    }
                });

                if (firstErrorEl) {
                    e.preventDefault();
                    firstErrorEl.focus();
                    return false;
                }

                const $btn = $formCreate.find('#btnSubmitWaKomplain');
                $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                    <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>Menyimpan...</span>
                `);
            });
        }
    });
</script>
@endpush
