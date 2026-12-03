@forelse ($detail as $d)
    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition">
        <td class="py-1.5 px-3 text-center text-slate-500 font-mono-num">{{ $loop->iteration }}</td>
        <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-200">{{ $d['kode_pelanggan'] }}</td>
        <td class="py-1.5 px-3 font-medium text-slate-800 dark:text-slate-100">{{ $d['nama_pelanggan'] }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-700 dark:text-slate-200">{{ formatAngka($d['jml_dus']) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d['diskon_reguler']) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ formatAngka($d['diskon_kumulatif']) }}</td>
        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400">{{ formatAngka($d['cashback']) }}</td>
        <td class="py-1.5 px-3 text-center">
            <div class="flex items-center justify-center gap-1">
                <button type="button"
                        class="btnDetailfaktur w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-[#284c9a] dark:text-blue-300 inline-flex items-center justify-center transition cursor-pointer"
                        kode_pelanggan="{{ $d['kode_pelanggan'] }}"
                        top="{{ $top }}"
                        title="Lihat Detail Faktur">
                    <i data-lucide="file-search" class="w-3 h-3"></i>
                </button>
                <form action="#" class="formAddpelanggan inline-flex m-0 p-0" method="POST">
                    @csrf
                    <input type="hidden" name="kode_pelanggan" value="{{ $d['kode_pelanggan'] }}">
                    <input type="hidden" name="jml_dus" value="{{ $d['jml_dus'] }}">
                    <input type="hidden" name="diskon_reguler" value="{{ $d['diskon_reguler'] }}">
                    <input type="hidden" name="diskon_kumulatif" value="{{ $d['diskon_kumulatif'] }}">
                    <input type="hidden" name="kode_pencairan" value="{{ $kode_pencairan }}">
                    <input type="hidden" name="top" value="{{ $top }}">
                    <button type="submit"
                            class="btnTambahfaktur w-6 h-6 rounded-md bg-emerald-50 dark:bg-emerald-950/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center transition cursor-pointer"
                            title="Tambahkan Pelanggan">
                        <i data-lucide="plus" class="w-3 h-3"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="py-6 px-3 text-center text-xs text-slate-400">
            Tidak ada pelanggan yang memenuhi kriteria.
        </td>
    </tr>
@endforelse
