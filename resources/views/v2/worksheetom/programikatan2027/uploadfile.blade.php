<form action="{{ route('programikatan2027.updatefile', [Crypt::encrypt($detail->no_pengajuan), Crypt::encrypt($detail->kode_pelanggan)]) }}"
    method="POST" id="formUpload2027" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @method('PUT')

    <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-xs">
        <div class="font-bold text-slate-800 dark:text-slate-100">{{ $detail->kode_pelanggan }} — {{ $detail->nama_pelanggan }}</div>
        <div class="text-[11px] text-slate-500 mt-0.5">Upload surat kesepakatan yang sudah ditandatangani (PDF/JPG/PNG, maks 5MB).</div>
    </div>

    <div>
        <label for="file_doc_upload27" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
            File Dokumen Kesepakatan <span class="text-rose-500">*</span>
        </label>
        <input type="file" name="file_doc" id="file_doc_upload27" accept=".pdf,.jpg,.jpeg,.png" required
            class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#284c9a] file:text-white hover:file:bg-[#1e3a78] border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer">
    </div>

    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal2027()"
            class="h-[36px] px-4 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            Batal
        </button>
        <button type="submit"
            class="h-[36px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition cursor-pointer">
            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
            <span>Upload Dokumen</span>
        </button>
    </div>
</form>
