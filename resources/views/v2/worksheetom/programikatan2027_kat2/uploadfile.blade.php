<form action="{{ route('programikatan2027kat2.updatefile', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Upload Dokumen Kesepakatan (PDF / JPG / PNG)</label>
        <input type="file" name="file_doc" accept=".pdf,.jpg,.jpeg,.png" required
            class="w-full h-[38px] px-2.5 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
    </div>
    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModalPesertaKat2()" class="h-[36px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 cursor-pointer">Batal</button>
        <button type="submit" class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold cursor-pointer">Upload</button>
    </div>
</form>
