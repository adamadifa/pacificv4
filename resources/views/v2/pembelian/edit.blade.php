@extends('layouts.app')
@section('titlepage', 'Edit Pembelian')

@section('navigasi')
    <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-400">Home</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-slate-400">Keuangan</span>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <a href="{{ route('pembelian.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">Pembelian</a>
        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
        <span class="text-brand-600 dark:text-brand-400 font-bold">Edit ({{ $pembelian->no_bukti }})</span>
    </div>
@endsection

@section('content')
<div class="space-y-3.5 w-full">

    <!-- PAGE TITLE BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white leading-tight">Edit Pembelian</h3>
            <p class="text-[11px] text-slate-400 mt-0.5 font-mono-num">No. Bukti: {{ $pembelian->no_bukti }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('pembelian.index') }}"
                class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-slate-700 dark:text-slate-200 text-xs font-bold transition shadow-2xs cursor-pointer shrink-0">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <form action="{{ route('pembelian.update', Crypt::encrypt($pembelian->no_bukti)) }}" method="POST" id="formPembelian" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">

            <!-- LEFT PANEL: DATA TRANSAKSI UTAMA (3 COLS) -->
            <div class="lg:col-span-3 space-y-3">
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 shadow-2xs space-y-2">

                    <div class="flex items-center gap-2 pb-2 border-b border-slate-200/80 dark:border-slate-800">
                        <i data-lucide="file-text" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Informasi Pembelian</h4>
                    </div>

                    <!-- No. Bukti -->
                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="barcode" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text" name="no_bukti" id="no_bukti" value="{{ $pembelian->no_bukti }}" placeholder="No. Bukti Pembelian"
                                class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition uppercase">
                        </div>
                    </div>

                    <!-- Tanggal Transaksi -->
                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text" name="tanggal" id="tanggal" value="{{ $pembelian->tanggal }}" placeholder="Tanggal Pembelian" readonly
                                class="flatpickr-datepmb w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer">
                        </div>
                    </div>

                    <!-- Supplier -->
                    <div>
                        <div class="relative select2-container-v2">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                            </div>
                            <select name="kode_supplier" id="kode_supplier" class="select2Kodesupplier w-full">
                                <option value="">Pilih Supplier</option>
                                @foreach ($supplier as $d)
                                    <option value="{{ $d->kode_supplier }}" {{ $pembelian->kode_supplier == $d->kode_supplier ? 'selected' : '' }}>
                                        {{ textUpperCase($d->nama_supplier) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Asal Ajuan (Disabled seperti V1) -->
                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="folder-tree" class="w-3.5 h-3.5"></i>
                            </div>
                            <select name="kode_asal_pengajuan" id="kode_asal_pengajuan" disabled
                                class="w-full h-[36px] pl-8 pr-8 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300 appearance-none cursor-not-allowed">
                                <option value="">Asal Ajuan</option>
                                @foreach ($asal_ajuan as $d)
                                    <option value="{{ $d['kode_group'] }}" {{ $pembelian->kode_asal_pengajuan == $d['kode_group'] ? 'selected' : '' }}>
                                        {{ $d['nama_group'] }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-3 h-3"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Jenis Transaksi (Tunai / Kredit) -->
                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                            </div>
                            <select name="jenis_transaksi" id="jenis_transaksi"
                                class="w-full h-[36px] pl-8 pr-8 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition appearance-none cursor-pointer">
                                <option value="">Tunai / Kredit</option>
                                <option value="T" {{ $pembelian->jenis_transaksi == 'T' ? 'selected' : '' }}>Tunai</option>
                                <option value="K" {{ $pembelian->jenis_transaksi == 'K' ? 'selected' : '' }}>Kredit</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-3 h-3"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Jatuh Tempo -->
                    <div id="containerJatuhTempo">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text" name="jatuh_tempo" id="jatuh_tempo" value="{{ $pembelian->jatuh_tempo }}" placeholder="Tanggal Jatuh Tempo" readonly
                                class="flatpickr-datepmb w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer">
                        </div>
                    </div>

                    <!-- Status PPN & Kategori Transaksi -->
                    <div class="pt-2 border-t border-slate-200/80 dark:border-slate-800 space-y-2">
                        <!-- PPN Segmented Cards -->
                        <div>
                            <span class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">PPN</span>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="cursor-pointer group">
                                    <input type="radio" name="ppn" id="ppn1" value="1" class="peer hidden" {{ $pembelian->ppn == '1' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center gap-2 transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                        <span class="text-xs">Ya</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="ppn" id="ppn2" value="0" class="peer hidden" {{ $pembelian->ppn == '0' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center gap-2 transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <i data-lucide="minus-circle" class="w-3.5 h-3.5"></i>
                                        <span class="text-xs">Tidak</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Kategori Transaksi Segmented Cards -->
                        <div>
                            <span class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Kategori Transaksi</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <label class="cursor-pointer group">
                                    <input type="radio" name="kategori_transaksi" id="inlineRadio1" value="MP" class="peer hidden" {{ $pembelian->kategori_transaksi == 'MP' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <span class="text-xs">MP</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="kategori_transaksi" id="inlineRadio2" value="PC" class="peer hidden" {{ $pembelian->kategori_transaksi == 'PC' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <span class="text-xs">Pacific</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="kategori_transaksi" id="inlineRadio3" value="PB" class="peer hidden" {{ $pembelian->kategori_transaksi == 'PB' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <span class="text-xs">Pribadi</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="kategori_transaksi" id="inlineRadio4" value="IP" class="peer hidden" {{ $pembelian->kategori_transaksi == 'IP' ? 'checked' : '' }}>
                                    <div class="h-[36px] px-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 flex items-center justify-center transition hover:bg-slate-50 dark:hover:bg-slate-800/60 peer-checked:border-[#284c9a] peer-checked:bg-blue-50/70 dark:peer-checked:bg-blue-950/40 peer-checked:text-[#284c9a] dark:peer-checked:text-blue-300 peer-checked:font-bold shadow-2xs">
                                        <span class="text-xs">IP</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT PANEL: DETAIL RINCIAN BARANG, POTONGAN & TOTAL (9 COLS) -->
            <div class="lg:col-span-9 space-y-3">

                <!-- CARD FORM TAMBAH BARANG / ALERT HISTORI BAYAR -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-3 shadow-2xs space-y-2.5">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200/80 dark:border-slate-800">
                        <div class="flex items-center gap-2">
                            <i data-lucide="shopping-cart" class="w-4 h-4 text-[#284c9a] dark:text-blue-400"></i>
                            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Detail Pembelian</h4>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 block font-semibold">Total Pembelian</span>
                            <span id="grandtotal_text" class="text-base font-black font-mono-num text-[#284c9a] dark:text-blue-400 leading-tight">0</span>
                        </div>
                    </div>

                    @if ($cekhistoribayar > 0)
                        <div class="rounded-lg border border-amber-200 dark:border-amber-800/70 bg-amber-50/80 dark:bg-amber-950/30 px-3 py-2.5 text-xs text-amber-800 dark:text-amber-300 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-2">
                                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 mt-0.5 text-amber-600"></i>
                                <p>Data Pembelian dengan No. Bukti <span class="font-bold font-mono-num">{{ $pembelian->no_bukti }}</span> sudah memiliki histori pembayaran oleh keuangan. Untuk tambah data barang, edit quantity atau harga, silakan hubungi Bagian Keuangan untuk pembatalan pembayaran terlebih dahulu.</p>
                            </div>
                            <a href="{{ request()->url() }}" class="h-[30px] px-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-1 shrink-0 transition" title="Refresh">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    @else
                        <!-- Baris 1: Nama Barang, Qty, Harga, Penyesuaian -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-start">
                            <div class="lg:col-span-4">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="package" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <input type="text" name="nama_barang" id="nama_barang" placeholder="Nama Barang (Klik)" readonly
                                        class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition cursor-pointer">
                                    <input type="hidden" id="kode_barang" name="kode_barang">
                                </div>
                            </div>

                            <div class="lg:col-span-2">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <input type="text" name="jumlah" id="jumlah" placeholder="Qty"
                                        class="number-separator text-right w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <input type="text" name="harga" id="harga" placeholder="Harga"
                                        class="number-separator text-right w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <input type="text" name="penyesuaian" id="penyesuaian" placeholder="Penyesuaian"
                                        class="number-separator text-right w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                </div>
                            </div>
                        </div>

                        <!-- Baris 2: Akun, Cabang, Keterangan, Tambah & Reset -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-start">
                            <div class="lg:col-span-4">
                                <div class="relative select2-container-v2">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                        <i data-lucide="book" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <select name="kode_akun" id="kode_akun" class="select2Kodeakun w-full">
                                        <option value="">Akun</option>
                                        @foreach ($coa as $d)
                                            <option value="{{ $d->kode_akun }}">{{ $d->kode_akun }} - {{ $d->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <div class="relative select2-container-v2">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-20">
                                        <i data-lucide="building" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <select name="kode_cabang" id="kode_cabang" class="select2Kodecabang w-full">
                                        <option value="">Cabang</option>
                                        @foreach ($cabang as $d)
                                            <option value="{{ $d->kode_cabang }}">{{ textUpperCase($d->nama_cabang) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <input type="text" name="keterangan" id="keterangan" placeholder="Keterangan"
                                        class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                                </div>
                            </div>

                            <div class="lg:col-span-2 flex items-center gap-1.5">
                                <button type="button" id="btnTambahbarang"
                                    class="flex-1 h-[36px] px-2.5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition flex items-center justify-center gap-1 shadow-xs cursor-pointer">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Tambah</span>
                                </button>
                                <a href="{{ request()->url() }}" id="btnReset" title="Reset"
                                    class="w-[36px] h-[36px] rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400 border border-rose-200 dark:border-rose-800/70 inline-flex items-center justify-center transition shrink-0">
                                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ERROR BANNER RINCIAN BARANG -->
                <div id="error_rincian_barang" class="hidden p-2.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span>Rincian barang pembelian tidak boleh kosong!</span>
                </div>

                <!-- TABEL RINCIAN BARANG PEMBELIAN -->
                <div id="cardTabelBarang" class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-2xs transition">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-separate border-spacing-0 whitespace-nowrap">
                            <thead>
                                <tr class="bg-[#284c9a] text-white">
                                    <th colspan="9" class="px-3.5 py-2 bg-[#284c9a] text-white border-0">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-blue-200"></i>
                                                <span class="text-xs font-bold text-white uppercase tracking-wider">Daftar Rincian Barang Pembelian</span>
                                            </div>
                                            <span class="text-[11px] font-semibold text-white/80 font-mono-num">{{ $detail->count() }} Item</span>
                                        </div>
                                    </th>
                                </tr>
                                <tr class="bg-[#1e3a78] text-white text-[11px]">
                                    <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Kode</th>
                                    <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 min-w-[160px]">Nama Barang</th>
                                    <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Qty</th>
                                    <th class="py-2 px-3 text-right font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Harga</th>
                                    <th class="py-2 px-3 text-right font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Peny</th>
                                    <th class="py-2 px-3 text-right font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Total</th>
                                    <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 min-w-[140px]">Kode Akun</th>
                                    <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Cabang</th>
                                    <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">#</th>
                                </tr>
                            </thead>
                            <tbody id="loadbarang" class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @php
                                    $total_pembelian = 0;
                                    $no = 1;
                                @endphp
                                @foreach ($detail as $d)
                                    @php
                                        $subtotal = $d->jumlah * $d->harga;
                                        $total = $subtotal + $d->penyesuaian;
                                        $total_pembelian += $total;
                                        $bg = !empty($d->kode_cr)
                                            ? 'bg-sky-50/80 hover:bg-sky-100/70 dark:bg-sky-950/40'
                                            : 'hover:bg-slate-50/80 dark:hover:bg-slate-800/50';
                                    @endphp
                                    <tr class="{{ $bg }} transition-colors" id="index_{{ $no }}">
                                        <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-200">
                                            <input type="hidden" name="kode_barang_item[]" value="{{ $d->kode_barang }}" class="kode_barang" />
                                            <input type="hidden" name="jumlah_item[]" value="{{ formatAngkaDesimal($d->jumlah) }}" class="jumlah" />
                                            <input type="hidden" name="harga_item[]" value="{{ formatAngkaDesimal($d->harga) }}" class="harga" />
                                            <input type="hidden" name="penyesuaian_item[]" value="{{ formatAngkaDesimal($d->penyesuaian) }}" class="penyesuaian" />
                                            <input type="hidden" name="kode_akun_item[]" value="{{ $d->kode_akun }}" class="kode_akun" />
                                            <input type="hidden" name="keterangan_item[]" value="{{ $d->keterangan }}" class="keterangan" />
                                            <input type="hidden" name="kode_cabang_item[]" value="{{ $d->kode_cabang }}" class="kode_cabang" />
                                            {{ $d->kode_barang }}
                                        </td>
                                        <td class="py-1.5 px-3 font-semibold text-slate-900 dark:text-slate-100">{{ textCamelCase($d->nama_barang) }}</td>
                                        <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-800 dark:text-slate-200">{{ formatAngkaDesimal($d->jumlah) }}</td>
                                        <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-300">{{ formatAngkaDesimal($d->harga) }}</td>
                                        <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-300">{{ formatAngkaDesimal($d->penyesuaian) }}</td>
                                        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900 dark:text-slate-100 totalharga">{{ formatAngkaDesimal($total) }}</td>
                                        <td class="py-1.5 px-3 text-[11px] text-slate-600 dark:text-slate-400">{{ $d->kode_akun }} - {{ $d->nama_akun }}</td>
                                        <td class="py-1.5 px-3 text-center font-semibold text-slate-700 dark:text-slate-300">{{ $d->kode_cabang ?: '-' }}</td>
                                        <td class="py-1.5 px-3 text-center">
                                            <div class="flex items-center justify-center gap-1">
                                                <a href="#" class="btnEditbarang w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-400 inline-flex items-center justify-center transition shadow-2xs" title="Edit Barang">
                                                    <i data-lucide="pencil" class="w-3 h-3"></i>
                                                </a>
                                                <a href="#" class="btnSplit w-6 h-6 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-950/50 dark:text-blue-400 inline-flex items-center justify-center transition shadow-2xs" title="Split Akun">
                                                    <i data-lucide="sliders-horizontal" class="w-3 h-3"></i>
                                                </a>
                                                @if (!empty($d->keterangan))
                                                    <span class="w-6 h-6 rounded-md bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400 inline-flex items-center justify-center cursor-help" title="{{ $d->keterangan }}">
                                                        <i data-lucide="info" class="w-3 h-3"></i>
                                                    </span>
                                                @endif
                                                @if ($cekhistoribayar === 0)
                                                    <a href="#" id="index_{{ $no }}" class="delete w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 inline-flex items-center justify-center transition shadow-2xs" title="Hapus">
                                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @php $no += 1; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-50 dark:bg-slate-800/60 font-bold border-t border-slate-200 dark:border-slate-800">
                                    <td colspan="5" class="py-2 px-3 text-right uppercase text-slate-700 dark:text-slate-300 text-[11px]">TOTAL</td>
                                    <td id="grandtotal" class="py-2 px-3 text-right font-mono-num text-slate-900 dark:text-slate-100 text-xs">{{ formatAngkaDesimal($total_pembelian) }}</td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- TABEL POTONGAN PEMBELIAN -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-2xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-separate border-spacing-0 whitespace-nowrap">
                            <thead>
                                <tr class="bg-[#284c9a] text-white">
                                    <th colspan="6" class="px-3.5 py-2 bg-[#284c9a] text-white border-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-1.5">
                                                <i data-lucide="tag" class="w-3.5 h-3.5 text-blue-200"></i>
                                                <span class="text-xs font-bold text-white uppercase tracking-wider">Potongan Pembelian</span>
                                            </div>
                                            @if ($cekhistoribayar === 0)
                                                <button type="button" id="tambahpotongan"
                                                    class="h-[28px] px-3 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold inline-flex items-center gap-1 transition shadow-xs cursor-pointer">
                                                    <i data-lucide="plus" class="w-3 h-3"></i>
                                                    <span>Tambah Potongan</span>
                                                </button>
                                            @endif
                                        </div>
                                    </th>
                                </tr>
                                <tr class="bg-[#1e3a78] text-white text-[11px]">
                                    <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Keterangan</th>
                                    <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Kode Akun</th>
                                    <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Qty</th>
                                    <th class="py-2 px-3 text-right font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Harga</th>
                                    <th class="py-2 px-3 text-right font-bold uppercase tracking-wider text-white/90 border-b border-blue-900">Total</th>
                                    <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 w-16">#</th>
                                </tr>
                            </thead>
                            <tbody id="loadpotongan" class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @php $no_potongan = 1; @endphp
                                @foreach ($potongan as $d)
                                    @php $subtotal_potongan = $d->jumlah * $d->harga; @endphp
                                    <tr id="index_potongan_{{ $no_potongan }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors">
                                        <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-200">
                                            <input type="hidden" name="keterangan_potongan_item[]" value="{{ $d->keterangan_penjualan }}" />
                                            <input type="hidden" name="kode_akun_potongan_item[]" value="{{ $d->kode_akun }}" />
                                            <input type="hidden" name="jumlah_potongan_item[]" value="{{ $d->jumlah }}" />
                                            <input type="hidden" name="harga_potongan_item[]" value="{{ $d->harga }}" />
                                            {{ $d->keterangan_penjualan }}
                                        </td>
                                        <td class="py-1.5 px-3 text-[11px] text-slate-600 dark:text-slate-400">{{ $d->kode_akun }} - {{ $d->nama_akun }}</td>
                                        <td class="py-1.5 px-3 text-center font-mono-num">{{ formatAngkaDesimal($d->jumlah) }}</td>
                                        <td class="py-1.5 px-3 text-right font-mono-num">{{ formatAngkaDesimal($d->harga) }}</td>
                                        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600 dark:text-rose-400">{{ formatAngkaDesimal($subtotal_potongan) }}</td>
                                        <td class="py-1.5 px-3 text-center">
                                            @if ($cekhistoribayar === 0)
                                                <div class="flex items-center justify-center gap-1">
                                                    <a href="#" id="index_potongan_{{ $no_potongan }}" class="editpotongan w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-400 inline-flex items-center justify-center transition shadow-2xs" title="Edit Potongan">
                                                        <i data-lucide="pencil" class="w-3 h-3"></i>
                                                    </a>
                                                    <a href="#" id="index_potongan_{{ $no_potongan }}" class="deletepotongan w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 inline-flex items-center justify-center transition shadow-2xs" title="Hapus Potongan">
                                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @php $no_potongan++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- SUBMIT & CONFIRMATION SECTION -->
                    <div class="p-3 sm:p-3.5 border-t border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="aggrement" id="defaultCheck3" value="aggrement" class="agreement w-4 h-4 rounded text-[#284c9a] focus:ring-[#284c9a]">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                Yakin Akan Disimpan ?
                            </span>
                        </label>

                        <div id="saveButton" class="hidden pt-2 border-t sm:border-t-0 sm:pt-0 border-slate-100 dark:border-slate-800">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('pembelian.index') }}"
                                    class="h-[36px] px-4 inline-flex items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-slate-700 dark:text-slate-200 text-xs font-bold transition cursor-pointer">
                                    Batal
                                </a>
                                <button type="submit" id="btnSimpan"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                                    <i data-lucide="save" class="w-3.5 h-3.5"></i>
                                    <span>Simpan Perubahan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- MODAL UMUM (EDIT BARANG, SPLIT, TAMBAH/EDIT POTONGAN) -->
<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden bg-white dark:bg-slate-900">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <h4 class="modal-title text-sm font-bold text-slate-800 dark:text-slate-100"></h4>
                <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer" data-bs-dismiss="modal" aria-label="Close">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="modal-body p-4" id="loadmodal"></div>
        </div>
    </div>
</div>

<!-- MODAL PILIH BARANG DARI DATATABLE -->
<div class="modal fade" id="modalBarang" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden bg-white dark:bg-slate-900">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-[#284c9a] dark:text-blue-400 flex items-center justify-center">
                        <i data-lucide="box" class="w-4 h-4"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Data Barang</h4>
                </div>
                <button type="button" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition cursor-pointer" data-bs-dismiss="modal" aria-label="Close">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="modal-body p-4 overflow-x-auto">
                <table class="w-full text-xs text-left border-separate border-spacing-0 whitespace-nowrap" id="tabelbarang" width="100%">
                    <thead>
                        <tr class="bg-[#1e3a78] text-white text-[11px]">
                            <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 w-24">KODE</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 min-w-[200px]">NAMA BARANG</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 w-20">SATUAN</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 min-w-[120px]">JENIS</th>
                            <th class="py-2 px-3 font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 min-w-[140px]">KATEGORI</th>
                            <th class="py-2 px-3 text-center font-bold uppercase tracking-wider text-white/90 border-b border-blue-900 w-16">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(document).ready(function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        const form = $("#formPembelian");
        let baris = {{ $no }};
        let barisPotongan = {{ $no_potongan }};
        let currentRow = null;
        let currentRowPotongan = null;

        if (typeof easyNumberSeparator !== 'undefined') {
            easyNumberSeparator({
                selector: '.number-separator',
                separator: '.',
                decimalSeparator: ',',
            });
        }

        if (typeof flatpickr !== 'undefined') {
            $(".flatpickr-datepmb").flatpickr({
                dateFormat: "Y-m-d"
            });
        }

        form.find("#no_bukti").on('keydown keyup', function(e) {
            if (e.key === ' ') {
                e.preventDefault();
            }
            this.value = this.value.toUpperCase();
        });

        $('.select2Kodesupplier').select2({ placeholder: 'Pilih Supplier', allowClear: true, width: '100%' });
        $('.select2Kodeakun').select2({ placeholder: 'Akun', allowClear: true, width: '100%' });
        $('.select2Kodecabang').select2({ placeholder: 'Cabang', allowClear: true, width: '100%' });

        function convertNumber(number) {
            if (!number) return 0;
            let formatted = number.toString().replace(/\./g, '');
            formatted = formatted.replace(/,/g, '.');
            return parseFloat(formatted) || 0;
        }

        function numberFormat(number, decimals, dec_point, thousands_sep) {
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
            var n = !isFinite(+number) ? 0 : +number,
                prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                sep = typeof thousands_sep === 'undefined' ? ',' : thousands_sep,
                dec = typeof dec_point === 'undefined' ? '.' : dec_point,
                s = '',
                toFixedFix = function(n, prec) {
                    var k = Math.pow(10, prec);
                    return '' + Math.round(n * k) / k;
                };
            s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
            if (s[0].length > 3) {
                s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
            }
            if ((s[1] || '').length < prec) {
                s[1] = s[1] || '';
                s[1] += new Array(prec - s[1].length + 1).join('0');
            }
            return s.join(dec);
        }

        function calculateTotal() {
            let grandTotal = 0;
            $('.totalharga').each(function() {
                grandTotal += parseFloat(convertNumber($(this).text())) || 0;
            });
            $('#grandtotal').text(numberFormat(grandTotal, '2', ',', '.'));
            $('#grandtotal_text').text(numberFormat(grandTotal, '2', ',', '.'));
        }
        calculateTotal();

        function showInlineError($el, msg) {
            clearInlineError($el);
            $el.addClass("border-rose-500 ring-1 ring-rose-500");
            const $rel = $el.closest(".relative");
            if ($rel.length) {
                $rel.find("i").addClass("text-rose-500");
                $rel.after(`
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>${msg}</span>
                    </p>
                `);
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();
            $el.focus();
        }

        function clearInlineError($el) {
            $el.removeClass("border-rose-500 ring-1 ring-rose-500");
            const $rel = $el.closest(".relative");
            if ($rel.length) {
                $rel.find("i").removeClass("text-rose-500");
                $rel.next(".field-error-msg").remove();
            }
        }

        function resetForm() {
            form.find("#kode_barang").val("");
            form.find("#nama_barang").val("");
            form.find("#jumlah").val("");
            form.find("#harga").val("");
            form.find("#penyesuaian").val("");
            form.find('.select2Kodeakun').val('').trigger("change");
            form.find("#keterangan").val("");
            form.find('.select2Kodecabang').val('').trigger("change");
        }

        function loadTablebarang(kode_group = "000") {
            $('#tabelbarang').DataTable({
                processing: true,
                serverSide: true,
                order: [[0, 'asc']],
                ajax: `/barangpembelian/${kode_group}/getbarangjson`,
                bAutoWidth: false,
                bDestroy: true,
                columns: [
                    { data: 'kode_barang', name: 'kode_barang', orderable: true, searchable: true, width: '10%' },
                    { data: 'namabarang', name: 'nama_barang', orderable: true, searchable: true, width: '40%' },
                    { data: 'satuan', name: 'satuan', orderable: true, searchable: false, width: '10%' },
                    { data: 'jenisbarang', name: 'jenisbarang', orderable: true, searchable: false, width: '20%' },
                    { data: 'nama_kategori', name: 'nama_kategori', orderable: true, searchable: false, width: '20%' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, width: '5%' }
                ]
            });
        }

        $("#nama_barang").click(function() {
            clearInlineError($(this));
            let kode_group = form.find("#kode_asal_pengajuan").val();
            if (!kode_group) {
                showInlineError(form.find("#kode_asal_pengajuan"), "Asal Ajuan harus dipilih!");
            } else {
                loadTablebarang(kode_group);
                $("#modalBarang").modal("show");
            }
        });

        $('#tabelbarang tbody').on('click', '.pilihBarang', function(e) {
            e.preventDefault();
            const kode_barang = $(this).attr('kode_barang');
            const nama_barang = $(this).attr('nama_barang');
            const kode_jenis_barang = $(this).attr('kode_jenis_barang');

            if (kode_jenis_barang == 'BB') {
                form.find("#kode_akun").val('5-1101').trigger('change');
            } else if (kode_jenis_barang == 'BT') {
                form.find("#kode_akun").val('5-1102').trigger('change');
            } else if (kode_jenis_barang == 'KM') {
                form.find("#kode_akun").val('5-1103').trigger('change');
            } else {
                form.find("#kode_akun").val('').trigger('change');
            }

            form.find("#kode_barang").val(kode_barang);
            form.find("#nama_barang").val(nama_barang);
            clearInlineError(form.find("#nama_barang"));
            $("#modalBarang").modal("hide");
            form.find("#jumlah").focus();
        });

        function buildBarangRowHtml(id, kode_barang, nama_barang, jumlah, harga, penyesuaian, totalFormatted, kode_akun, nama_akun, keterangan, kode_cabang, bg) {
            return `
            <tr id="${id}" class="${bg} transition-colors">
                <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-200">
                    <input type="hidden" name="kode_barang_item[]" value="${kode_barang}" class="kode_barang" />
                    <input type="hidden" name="jumlah_item[]" value="${jumlah}" class="jumlah" />
                    <input type="hidden" name="harga_item[]" value="${harga}" class="harga" />
                    <input type="hidden" name="penyesuaian_item[]" value="${penyesuaian}" class="penyesuaian" />
                    <input type="hidden" name="kode_akun_item[]" value="${kode_akun}" class="kode_akun" />
                    <input type="hidden" name="keterangan_item[]" value="${keterangan}" class="keterangan" />
                    <input type="hidden" name="kode_cabang_item[]" value="${kode_cabang}" class="kode_cabang" />
                    ${kode_barang}
                </td>
                <td class="py-1.5 px-3 font-semibold text-slate-900 dark:text-slate-100">${nama_barang}</td>
                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-800 dark:text-slate-200">${jumlah}</td>
                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-300">${harga}</td>
                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-300">${penyesuaian}</td>
                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900 dark:text-slate-100 totalharga">${totalFormatted}</td>
                <td class="py-1.5 px-3 text-[11px] text-slate-600 dark:text-slate-400">${nama_akun}</td>
                <td class="py-1.5 px-3 text-center font-semibold text-slate-700 dark:text-slate-300">${kode_cabang || '-'}</td>
                <td class="py-1.5 px-3 text-center">
                    <div class="flex items-center justify-center gap-1">
                        <a href="#" class="btnEditbarang w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-400 inline-flex items-center justify-center transition shadow-2xs" title="Edit Barang">
                            <i data-lucide="pencil" class="w-3 h-3"></i>
                        </a>
                        <a href="#" class="btnSplit w-6 h-6 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-950/50 dark:text-blue-400 inline-flex items-center justify-center transition shadow-2xs" title="Split Akun">
                            <i data-lucide="sliders-horizontal" class="w-3 h-3"></i>
                        </a>
                        ${keterangan ? `<span class="w-6 h-6 rounded-md bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400 inline-flex items-center justify-center cursor-help" title="${keterangan}"><i data-lucide="info" class="w-3 h-3"></i></span>` : ''}
                        @if ($cekhistoribayar === 0)
                            <a href="#" id="${id}" class="delete w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 inline-flex items-center justify-center transition shadow-2xs" title="Hapus">
                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                            </a>
                        @endif
                    </div>
                </td>
            </tr>`;
        }

        function addBarang() {
            const kode_barang = form.find("#kode_barang").val();
            const nama_barang = form.find("#nama_barang").val();
            const jumlah = form.find("#jumlah").val();
            const harga = form.find("#harga").val();
            const penyesuaian = form.find("#penyesuaian").val() || "0";
            const dataAkun = form.find("#kode_akun :selected").select2(this.data);
            const kode_akun = $(dataAkun).val();
            const nama_akun = $(dataAkun).text();
            const keterangan = form.find("#keterangan").val();
            const kode_cabang = form.find("#kode_cabang").val();

            if (!kode_barang) {
                showInlineError(form.find("#nama_barang"), "Barang wajib dipilih!");
                return;
            }
            if (!jumlah || convertNumber(jumlah) === 0) {
                showInlineError(form.find("#jumlah"), "Qty barang wajib diisi!");
                return;
            }
            if (!harga || convertNumber(harga) === 0) {
                showInlineError(form.find("#harga"), "Harga satuan wajib diisi!");
                return;
            }
            if (!kode_akun) {
                showInlineError(form.find("#kode_akun"), "Akun wajib dipilih!");
                return;
            }

            baris = baris + 1;
            let jml = convertNumber(jumlah);
            let hrg = convertNumber(harga);
            let peny = convertNumber(penyesuaian);
            let total = parseFloat(jml) * parseFloat(hrg) + parseFloat(peny);
            let totalFormatted = numberFormat(total, '2', ',', '.');
            let bg = ((kode_akun.substring(0, 3) == '6-1' || kode_akun.substring(0, 3) == '6-2') && kode_cabang != '')
                ? "bg-sky-50/80 hover:bg-sky-100/70 dark:bg-sky-950/40"
                : "hover:bg-slate-50/80 dark:hover:bg-slate-800/50";

            let rowHtml = buildBarangRowHtml(`index_${baris}`, kode_barang, nama_barang, jumlah, harga, penyesuaian, totalFormatted, kode_akun, nama_akun, keterangan, kode_cabang, bg);
            $('#loadbarang').append(rowHtml);
            $("#cardTabelBarang").removeClass("border-rose-500 ring-1 ring-rose-500");
            $("#error_rincian_barang").addClass("hidden");
            if (typeof lucide !== 'undefined') lucide.createIcons();
            calculateTotal();
            resetForm();
        }

        form.find("#btnTambahbarang").click(function(e) {
            e.preventDefault();
            addBarang();
        });

        $(document).on('click', '.delete', function(e) {
            e.preventDefault();
            const id = $(this).attr("id");
            Swal.fire({
                title: "Hapus Barang Ini?",
                text: "Item akan dihapus dari daftar rincian pembelian.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal",
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer ml-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $(`#${id}`).remove();
                    calculateTotal();
                }
            });
        });

        // Edit Barang Modal
        $(document).on('click', '.btnEditbarang', function(e) {
            e.preventDefault();
            currentRow = $(this).closest('tr');
            let dataBarang = {
                kode_barang: currentRow.find('.kode_barang').val() || currentRow.find('td:eq(0)').text().trim(),
                nama_barang: currentRow.find('td:eq(1)').text().trim(),
                jumlah: currentRow.find('.jumlah').val() || currentRow.find('td:eq(2)').text().trim(),
                harga: currentRow.find('.harga').val() || currentRow.find('td:eq(3)').text().trim(),
                penyesuaian: currentRow.find('.penyesuaian').val() || currentRow.find('td:eq(4)').text().trim(),
                kode_akun: currentRow.find('.kode_akun').val(),
                keterangan: currentRow.find('.keterangan').val(),
                kode_cabang: currentRow.find('.kode_cabang').val(),
                cekhistoribayar: "{{ $cekhistoribayar }}"
            };

            $.ajax({
                type: 'POST',
                url: '/pembelian/editbarang',
                data: { _token: "{{ csrf_token() }}", databarang: dataBarang },
                cache: false,
                success: function(respond) {
                    $("#modal").modal("show");
                    $("#modal").find(".modal-title").text("Edit Barang");
                    $("#loadmodal").html(respond);
                    $("#modal").find(".modal-dialog").removeClass("modal-xxl modal-xl");
                }
            });
        });

        $(document).on('submit', '#formEditbarang', function(e) {
            e.preventDefault();
            const kode_barang = $(this).find("#kode_barang").val();
            const nama_barang = $(this).find("#nama_barang").val();
            const jumlah = $(this).find("#jumlah").val();
            const harga = $(this).find("#harga").val();
            const penyesuaian = $(this).find("#penyesuaian").val() || "0";
            const dataAkun = $(this).find("#kode_akun_editBarang :selected").select2(this.data);
            const kode_akun = $(dataAkun).val();
            const nama_akun = $(dataAkun).text();
            const keterangan = $(this).find("#keterangan").val();
            const kode_cabang = $(this).find("#kode_cabang_editBarang").val();

            if (!jumlah || jumlah === "0") {
                Swal.fire({ title: "Oops!", text: "Qty Tidak Boleh Kosong!", icon: "warning" });
                return;
            }
            if (!harga || harga === "0") {
                Swal.fire({ title: "Oops!", text: "Harga Tidak Boleh Kosong!", icon: "warning" });
                return;
            }
            if (!kode_akun) {
                Swal.fire({ title: "Oops!", text: "Akun Harus Diisi!", icon: "warning" });
                return;
            }

            baris = baris + 1;
            let jml = convertNumber(jumlah);
            let hrg = convertNumber(harga);
            let peny = convertNumber(penyesuaian);
            let total = parseFloat(jml) * parseFloat(hrg) + parseFloat(peny);
            let totalFormatted = numberFormat(total, '2', ',', '.');
            let bg = ((kode_akun.substring(0, 3) == '6-1' || kode_akun.substring(0, 3) == '6-2') && kode_cabang != '')
                ? "bg-sky-50/80 hover:bg-sky-100/70 dark:bg-sky-950/40"
                : "hover:bg-slate-50/80 dark:hover:bg-slate-800/50";

            let newRow = buildBarangRowHtml(`index_${baris}`, kode_barang, nama_barang, numberFormat(jml, '2', ',', '.'), harga, penyesuaian, totalFormatted, kode_akun, nama_akun, keterangan, kode_cabang, bg);
            currentRow.replaceWith(newRow);
            $("#modal").modal("hide");
            if (typeof lucide !== 'undefined') lucide.createIcons();
            calculateTotal();
        });

        // Split Barang Modal
        let grandTotalsplit = 0;
        function calculateTotalsplit() {
            const formSplit = $(document).find("#formSplitbarang");
            let grandTotal = 0;
            formSplit.find('.totalharga').each(function() {
                grandTotal += parseFloat(convertNumber($(this).text())) || 0;
            });
            formSplit.find('#grandtotal').text(numberFormat(grandTotal, '2', ',', '.'));
            grandTotalsplit = grandTotal;
        }

        $(document).on('click', '.btnSplit', function(e) {
            e.preventDefault();
            currentRow = $(this).closest('tr');
            let dataBarang = {
                kode_barang: currentRow.find('.kode_barang').val() || currentRow.find('td:eq(0)').text().trim(),
                nama_barang: currentRow.find('td:eq(1)').text().trim(),
                jumlah: currentRow.find('.jumlah').val() || currentRow.find('td:eq(2)').text().trim(),
                harga: currentRow.find('.harga').val() || currentRow.find('td:eq(3)').text().trim(),
                penyesuaian: currentRow.find('.penyesuaian').val() || currentRow.find('td:eq(4)').text().trim(),
                kode_akun: currentRow.find('.kode_akun').val(),
                keterangan: currentRow.find('.keterangan').val(),
                kode_cabang: currentRow.find('.kode_cabang').val()
            };

            $.ajax({
                type: 'POST',
                url: '/pembelian/splitbarang',
                data: { _token: "{{ csrf_token() }}", databarang: dataBarang },
                cache: false,
                success: function(respond) {
                    $("#modal").modal("show");
                    $("#modal").find(".modal-title").text("Split Barang");
                    $("#loadmodal").html(respond);
                    $("#modal").find(".modal-dialog").addClass("modal-xl");
                    calculateTotalsplit();
                }
            });
        });

        $(document).on('submit', '#formSplitbarang', function(e) {
            e.preventDefault();
            $('.deleteSplit').remove();
            const totalSplit = convertNumber($(this).find('#totalSplit').text());
            if (parseFloat(grandTotalsplit) != parseFloat(totalSplit)) {
                Swal.fire({ title: "Oops!", text: "Jumlah Harus Sama dengan Item Yang di Split!", icon: "warning" });
            } else {
                var rows = $(document).find("#loadsplitbarang tr").clone();
                currentRow.replaceWith(rows);
                $("#modal").modal("hide");
                if (typeof lucide !== 'undefined') lucide.createIcons();
                calculateTotal();
            }
        });

        // Tambah & Edit Potongan
        form.find("#tambahpotongan").click(function(e) {
            e.preventDefault();
            $("#modal").modal("show");
            $("#modal").find(".modal-title").text("Tambah Potongan");
            $("#modal").find(".modal-dialog").removeClass("modal-xl");
            $("#modal").find("#loadmodal").load(`/pembelian/createpotongan`);
        });

        $(document).on('submit', '#formPotongan', function(e) {
            e.preventDefault();
            const keterangan = $(this).find("#keterangan_potongan").val();
            const jumlah = $(this).find("#jumlah_potongan").val();
            const harga = $(this).find("#harga_potongan").val();
            const total_potongan = $(this).find("#total_potongan").val();
            const dataAkun = $(this).find("#kode_akun_potongan :selected").select2(this.data);
            const kode_akun = $(dataAkun).val();
            const nama_akun = $(dataAkun).text();

            if (!keterangan || !jumlah || jumlah === "0" || !harga || !kode_akun) {
                Swal.fire({ title: "Oops!", text: "Lengkapi seluruh data potongan!", icon: "warning" });
                return false;
            }

            barisPotongan++;
            let row = `
                <tr id="index_potongan_${barisPotongan}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-200">
                        <input type="hidden" name="keterangan_potongan_item[]" value="${keterangan}" />
                        <input type="hidden" name="kode_akun_potongan_item[]" value="${kode_akun}" />
                        <input type="hidden" name="jumlah_potongan_item[]" value="${jumlah}" />
                        <input type="hidden" name="harga_potongan_item[]" value="${harga}" />
                        ${keterangan}
                    </td>
                    <td class="py-1.5 px-3 text-[11px] text-slate-600 dark:text-slate-400">${nama_akun}</td>
                    <td class="py-1.5 px-3 text-center font-mono-num">${jumlah}</td>
                    <td class="py-1.5 px-3 text-right font-mono-num">${harga}</td>
                    <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600 dark:text-rose-400">${total_potongan}</td>
                    <td class="py-1.5 px-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="#" id="index_potongan_${barisPotongan}" class="editpotongan w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-400 inline-flex items-center justify-center transition shadow-2xs" title="Edit Potongan">
                                <i data-lucide="pencil" class="w-3 h-3"></i>
                            </a>
                            <a href="#" id="index_potongan_${barisPotongan}" class="deletepotongan w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 inline-flex items-center justify-center transition shadow-2xs" title="Hapus Potongan">
                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                            </a>
                        </div>
                    </td>
                </tr>`;
            $('#loadpotongan').append(row);
            if (typeof lucide !== 'undefined') lucide.createIcons();
            $("#modal").modal("hide");
        });

        $(document).on('click', '.editpotongan', function(e) {
            e.preventDefault();
            currentRowPotongan = $(this).closest('tr');
            let datapotongan = {
                keterangan: currentRowPotongan.find('input[name="keterangan_potongan_item[]"]').val(),
                kode_akun: currentRowPotongan.find('input[name="kode_akun_potongan_item[]"]').val(),
                jumlah: currentRowPotongan.find('input[name="jumlah_potongan_item[]"]').val(),
                harga: currentRowPotongan.find('input[name="harga_potongan_item[]"]').val(),
                total: currentRowPotongan.find('td:eq(4)').text().trim()
            };

            $.ajax({
                type: 'POST',
                url: '/pembelian/editpotongan',
                data: { _token: "{{ csrf_token() }}", datapotongan: datapotongan },
                cache: false,
                success: function(respond) {
                    $("#modal").modal("show");
                    $("#modal").find(".modal-title").text("Edit Potongan");
                    $("#modal").find(".modal-dialog").removeClass("modal-xl");
                    $("#loadmodal").html(respond);
                }
            });
        });

        $(document).on('submit', '#formEditPotongan', function(e) {
            e.preventDefault();
            const keterangan = $(this).find("#keterangan_potongan").val();
            const jumlah = $(this).find("#jumlah_potongan").val();
            const harga = $(this).find("#harga_potongan").val();
            const total_potongan = $(this).find("#total_potongan").val();
            const dataAkun = $(this).find("#kode_akun_potongan :selected").select2(this.data);
            const kode_akun = $(dataAkun).val();
            const nama_akun = $(dataAkun).text();

            if (!keterangan || !jumlah || jumlah === "0" || !harga || !kode_akun) {
                Swal.fire({ title: "Oops!", text: "Lengkapi seluruh data potongan!", icon: "warning" });
                return false;
            }

            let html = `
                <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-200">
                    <input type="hidden" name="keterangan_potongan_item[]" value="${keterangan}" />
                    <input type="hidden" name="kode_akun_potongan_item[]" value="${kode_akun}" />
                    <input type="hidden" name="jumlah_potongan_item[]" value="${jumlah}" />
                    <input type="hidden" name="harga_potongan_item[]" value="${harga}" />
                    ${keterangan}
                </td>
                <td class="py-1.5 px-3 text-[11px] text-slate-600 dark:text-slate-400">${nama_akun}</td>
                <td class="py-1.5 px-3 text-center font-mono-num">${jumlah}</td>
                <td class="py-1.5 px-3 text-right font-mono-num">${harga}</td>
                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600 dark:text-rose-400">${total_potongan}</td>
                <td class="py-1.5 px-3 text-center">
                    <div class="flex items-center justify-center gap-1">
                        <a href="#" id="index_potongan_${barisPotongan}" class="editpotongan w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/50 dark:text-emerald-400 inline-flex items-center justify-center transition shadow-2xs" title="Edit Potongan">
                            <i data-lucide="pencil" class="w-3 h-3"></i>
                        </a>
                        <a href="#" id="index_potongan_${barisPotongan}" class="deletepotongan w-6 h-6 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 inline-flex items-center justify-center transition shadow-2xs" title="Hapus Potongan">
                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                        </a>
                    </div>
                </td>`;
            currentRowPotongan.html(html);
            if (typeof lucide !== 'undefined') lucide.createIcons();
            $("#modal").modal("hide");
        });

        $(document).on('click', '.deletepotongan', function(e) {
            e.preventDefault();
            const id = $(this).attr("id");
            Swal.fire({
                title: "Hapus Potongan Ini?",
                text: "Item potongan akan dihapus.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal",
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition cursor-pointer ml-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#loadpotongan").find(`#${id}`).remove();
                }
            });
        });

        // Toggle Agreement checkbox
        form.find('.agreement').change(function() {
            if (this.checked) {
                form.find("#saveButton").removeClass('hidden');
            } else {
                form.find("#saveButton").addClass('hidden');
            }
        });

        // Form Submit Validation
        form.submit(function(e) {
            const no_bukti = form.find("#no_bukti").val().trim();
            const tanggal = form.find("#tanggal").val().trim();
            const kode_supplier = form.find("#kode_supplier").val();
            const kode_asal_pengajuan = form.find("#kode_asal_pengajuan").val();
            const jenis_transaksi = form.find("#jenis_transaksi").val();
            const jatuh_tempo = form.find("#jatuh_tempo").val().trim();

            let hasError = false;

            if (!no_bukti) {
                showInlineError(form.find("#no_bukti"), "No. Bukti Pembelian wajib diisi!");
                hasError = true;
            }
            if (!tanggal) {
                showInlineError(form.find("#tanggal"), "Tanggal transaksi wajib diisi!");
                hasError = true;
            }
            if (!kode_supplier) {
                showInlineError(form.find("#kode_supplier"), "Supplier wajib dipilih!");
                hasError = true;
            }
            if (!kode_asal_pengajuan) {
                showInlineError(form.find("#kode_asal_pengajuan"), "Asal ajuan wajib dipilih!");
                hasError = true;
            }
            if (!jenis_transaksi) {
                showInlineError(form.find("#jenis_transaksi"), "Jenis transaksi wajib dipilih!");
                hasError = true;
            }
            if (jenis_transaksi == 'K' && !jatuh_tempo) {
                showInlineError(form.find("#jatuh_tempo"), "Tanggal jatuh tempo wajib diisi untuk transaksi kredit!");
                hasError = true;
            }
            if ($('#loadbarang tr').length === 0) {
                $("#cardTabelBarang").addClass("border-rose-500 ring-1 ring-rose-500");
                $("#error_rincian_barang").removeClass("hidden");
                if (typeof lucide !== 'undefined') lucide.createIcons();
                hasError = true;
            } else {
                $("#cardTabelBarang").removeClass("border-rose-500 ring-1 ring-rose-500");
                $("#error_rincian_barang").addClass("hidden");
            }

            if (hasError) {
                e.preventDefault();
                return false;
            }

            $("#btnSimpan").prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>Menyimpan Perubahan...</span>
            `);
        });

        form.on("input change", "input, select", function() {
            clearInlineError($(this));
        });

        $(document).on("select2:select select2:clear", function(e) {
            clearInlineError($(e.target));
        });
    });
</script>
@endpush
