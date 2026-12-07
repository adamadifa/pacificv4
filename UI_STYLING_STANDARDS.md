# Standar Desain UI & Komponen Frontend (Tailwind + Enterprise ERP)

Dokumen ini berisi aturan styling standar untuk **Form**, **Table**, **Card List & Statistic Strip**, **Validasi Form Interaktif**, serta **Alert & SweetAlert2**, mengacu pada desain halaman `/karyawan` dan sistem desain V2 agar mudah digunakan ulang di project lain.

---

## 1. Token & Prinsip Dasar

- **Warna Utama (Primary / Navy)**:
  - Strip Header / Card Statistik / Tab Aktif: `bg-[#284c9a]`
  - Sub-Header Kolom Tabel: `bg-[#1e3a78]`
  - Warna Aksen / Brand Button: `bg-brand-600 hover:bg-brand-700 active:bg-brand-800` (atau `#284c9a`)
- **Surface & Border (Light / Dark Mode)**:
  - Card: `bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800`
  - Teks Utama: `text-slate-900 dark:text-white`
  - Teks Sekunder / Deskripsi: `text-slate-400` atau `text-slate-500 dark:text-slate-400`
- **Angka Tabular**: Gunakan `font-mono-num` (atau `tabular-nums`) pada angka statistik, nominal, dan counter tabel agar kolom angka sejajar rapi.
- **Keselarasan Lebar Halaman**:
  - Bungkus Page Title Bar, Filter Card, Card Statistik, dan Tabel Data dalam satu container dengan lebar seragam (misal `w-full space-y-3.5` atau `max-w-5xl space-y-3.5`) agar tepi kiri dan kanan seluruh elemen sejajar (*flush*).

---

## 2. Styling Form

### 2.1. Aturan Umum Elemen Form
- **Border Radius**: Wajib `rounded-lg` (8px) pada input, select, button, dan segmented pill. Hindari `rounded-xl`/`rounded-2xl` pada kontrol form.
- **Tinggi Seragam**: `h-[34px]` (untuk filter/aksi kompak) atau `h-[36px]` (untuk input modal Create/Edit).
- **Wajib Icon Prefix (Lucide)**:
  Every input/select wajib memiliki ikon Lucide di sisi kiri:
  ```html
  <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
          <i data-lucide="user" class="w-3.5 h-3.5"></i>
      </div>
      <input type="text" name="nama" id="nama_create"
          class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition"
          placeholder="Masukkan nama...">
  </div>
  ```

### 2.2. Form Filter / Baris Pencarian (No-Label)
- **Tanpa Tag `<label>`**: Gunakan `placeholder` atau opsi default (`Semua Cabang`, `Semua Status`) agar baris filter ringkas dan sejajar.
- Tinggi seragam `h-[34px]`, jarak grid `gap-2 items-center`, dibungkus card:
  ```html
  <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs">
      <form action="..." method="GET">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
              <!-- Input & Select h-[34px] rounded-lg -->
          </div>
      </form>
  </div>
  ```

### 2.3. Form Modal Create & Edit
- **Wajib Label di Atas Input**:
  ```html
  <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
      Nama Lengkap <span class="text-rose-500">*</span>
  </label>
  ```
- **Tanda Bintang Merah (`*`)**: Wajib untuk setiap field mandatory (`<span class="text-rose-500">*</span>`).
- **Jarak Antar Baris Rapat**: Gunakan `space-y-2.5` atau `space-y-3` dan grid `gap-2` sampai `gap-2.5`.
- **Pengecualian**: Input opsional yang sejajar langsung dengan tombol aksi (misal input keterangan + tombol `Tambah`) cukup memakai `placeholder` tanpa `<label>` agar kompak.
- **Sub-Header Seksi Form (Anti-Uppercase)**:
  Judul seksi di dalam form/card **dilarang all-caps** (`uppercase`). Gunakan Title Case normal (`text-xs font-bold text-slate-700 dark:text-slate-200`) dengan icon Lucide `w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400` dan margin bawah `mb-2.5`.
- **Posisi Tombol Aksi Utama (Right-Aligned)**:
  Tombol `Batal` dan `Simpan` / `Submit` wajib rata kanan:
  ```html
  <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
      <button type="button" class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 transition">
          Batal
      </button>
      <button type="submit" class="h-[34px] px-4 rounded-lg bg-[#284c9a] hover:bg-[#1e3a78] text-white text-xs font-bold transition shadow-xs">
          Simpan Data
      </button>
  </div>
  ```

### 2.4. Input Tanggal (Wajib Flatpickr)
- Dilarang memakai `<input type="date">` bawaan browser.
- Gunakan `type="text"`, class `flatpickr-date`, `placeholder="Pilih Tanggal"`, format `Y-m-d`, dan `readonly`.

### 2.5. Dropdown Relasi Banyak (Wajib Select2)
- Tinggi `h-[36px]`, radius `rounded-lg`, padding kiri `36px` agar teks tidak menabrak icon prefix (`z-index: 20 !important; pointer-events: none !important;`), panah chevron SVG custom.
- Mount dropdown langsung ke `document.body` (tanpa `dropdownParent` modal) dengan `z-index: 99999 !important;` agar melayang rapi tanpa menggeser layout modal.
- Jika `allowClear` aktif, posisikan `.select2-selection__clear` secara absolut di kanan (`right: 28px !important; top: 50% !important; transform: translateY(-50%) !important;`) dan `padding-right: 50px !important;` pada teks seleksi.

### 2.6. Pencegahan Pergeseran Grid (Zero Layout Shift)
- Pada baris grid yang berisi input ber-`<label>` sejajar dengan tombol aksi:
  - **Dilarang `items-end`** (pesan error validasi akan mendorong tombol ke bawah).
  - **Wajib `items-start`** pada grid container.
  - Tambahkan label spacer transparan di atas tombol:
    ```html
    <label class="hidden sm:block text-xs font-bold text-transparent mb-1 select-none pointer-events-none">&nbsp;</label>
    ```

### 2.7. Standar Modal Dialog (Static Backdrop)
- Header modal bersih (`bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800`), **bukan** background warna solid.
- Dilarang menutup modal lewat klik backdrop luar atau tombol `Escape` — hanya tutup lewat tombol close (`×`) atau tombol `Batal`. Beri animasi pantulan ringan (`scale-[1.015] shadow-2xl` ~150ms) jika user mengklik backdrop luar.

---

## 3. Styling Table (Kompak ~36px)

### 3.1. Struktur Header 2 Baris (`thead`)
1. **Baris 1 — Strip Judul Tabel (`bg-[#284c9a]`)**:
   - Padding wajib `px-3.5 py-2` (jangan `py-1`/`py-1.5` atau `py-3`).
   - `colspan` harus sama persis dengan jumlah seluruh kolom aktif (`th`/`td`).
   - Memuat icon tema (`w-3.5 h-3.5`), judul (`text-xs font-bold text-white`), dan badge info/counter di kanan.
2. **Baris 2 — Header Kolom (`bg-[#1e3a78]`)**:
   - Padding wajib `py-2 px-3`.
   - Teks: `text-[11px] font-bold uppercase tracking-wider text-white/90`.
3. Jika tabel dibungkus Card Header dengan tombol aksi, background Card Header wajib disamakan (`bg-[#284c9a] text-white`, `px-3.5 py-2`), bukan putih.

### 3.2. Baris Data (`tbody`) & Tombol Aksi
- **No Text Wrap**: Gunakan `whitespace-nowrap` pada `<table>` dan atur lebar proporsional (`min-w-[...]`) pada kolom teks panjang.
- **Anti-Stacked Data**: Dilarang menumpuk 2 data vertikal dalam 1 sel `<td>` (misal kode + nama ditumpuk). Pisahkan menjadi kolom mandiri agar tinggi baris tetap seragam **~36px**.
- **Padding Sel (`td`)**: Wajib `py-1.5 px-3` (6px atas & bawah).
- **Tombol Aksi Kompak**:
  - Ukuran tombol `w-6 h-6 rounded-md` (24×24px) dengan icon Lucide `w-3 h-3`.
  - Wadah tombol: `flex items-center justify-center gap-1`.
  - Form tombol hapus wajib memakai `class="inline-flex m-0 p-0 deleteform"` agar tidak ada margin ekstra.

```html
<div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-[#284c9a] text-white">
                    <th colspan="6" class="px-3.5 py-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-blue-200"></i>
                                <span class="text-xs font-bold">Daftar Data</span>
                            </div>
                            <span class="text-[11px] font-semibold text-white/80 font-mono-num">Total: 100 Data</span>
                        </div>
                    </th>
                </tr>
                <tr class="bg-[#1e3a78] text-[11px] font-bold uppercase tracking-wider text-white/90">
                    <th class="py-2 px-3">No</th>
                    <th class="py-2 px-3">Kode</th>
                    <th class="py-2 px-3">Nama</th>
                    <th class="py-2 px-3">Cabang</th>
                    <th class="py-2 px-3">Status</th>
                    <th class="py-2 px-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                    <td class="py-1.5 px-3 font-mono-num text-slate-500">1</td>
                    <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-800 dark:text-slate-200">K001</td>
                    <td class="py-1.5 px-3 text-slate-700 dark:text-slate-300">Budi Santoso</td>
                    <td class="py-1.5 px-3 text-slate-600 dark:text-slate-400">Bandung</td>
                    <td class="py-1.5 px-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">Aktif</span>
                    </td>
                    <td class="py-1.5 px-3">
                        <div class="flex items-center justify-center gap-1">
                            <button type="button" class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition" title="Edit">
                                <i data-lucide="pencil" class="w-3 h-3"></i>
                            </button>
                            <form action="#" method="POST" class="inline-flex m-0 p-0 deleteform">
                                <button type="button" class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Hapus">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
```

### 3.3. Proteksi Dropdown Menu pada Kolom Sticky / Freeze
- Jika kolom Aksi memakai `sticky right-0 z-10`, saat menu dropdown aksi dibuka wajib menaikkan z-index parent `<td>` (`!z-40`) dan `<tr>` (`!z-30 relative`), lalu membersihkannya saat menu ditutup agar menu tidak tertutup baris tabel di bawahnya.

### 3.4. Pagination
- Tombol halaman aktif: `bg-[#284c9a] text-white font-bold font-mono-num shadow-xs`.
- Tombol tidak aktif: `border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100`.
- Ukuran kompak `h-7 min-w-[28px] px-2 rounded-lg text-xs`.
- Hindari memanggil `->total()` langsung jika memakai `simplePaginate()` atau `Collection` — gunakan `method_exists($data, 'total') ? $data->total() : $data->count()`.

---

## 4. Styling Card List & Statistic Strip

### 4.1. Statistic Cards Strip (Acuan `/karyawan`)
Disatukan dalam **satu card strip utuh** (bukan card terpisah dengan gap), menggunakan solid Pacific Navy `#284c9a`, inner divider `divide-white/15`, dan ornamen SVG halus:

```html
<div class="relative overflow-hidden rounded-xl bg-[#284c9a] text-white shadow-xs hover:shadow-md transition duration-200">
    <!-- Ornamen Latar Belakang -->
    <div class="absolute -right-8 -bottom-8 pointer-events-none text-white/[0.06]">
        <svg class="w-48 h-48" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="100" cy="100" r="80" stroke-dasharray="8 6" />
            <circle cx="100" cy="100" r="50" />
            <circle cx="100" cy="100" r="20" />
        </svg>
    </div>
    <div class="absolute left-1/4 -top-10 w-44 h-44 bg-white/[0.04] rounded-full blur-2xl pointer-events-none"></div>

    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
        <div class="p-3 sm:p-3.5 flex items-center justify-between group">
            <div class="space-y-0.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Data</span>
                <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">1.250</span>
                <span class="text-[10px] text-white/55 block">Keterangan ringkas</span>
            </div>
            <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                <i data-lucide="users" class="w-9 h-9"></i>
            </div>
        </div>
        <!-- Kolom metrik berikutnya... -->
    </div>
</div>
```

### 4.2. Card List / Card Seksi Konten
- **Radius & Border**: `rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs`.
- **Padding Seragam**: Gunakan `p-3 sm:p-3.5` secara konsisten di seluruh card seksi (jangan campur `p-2.5` dengan `p-3.5`).
- **Header Card List**:
  ```html
  <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-200/80 dark:border-slate-800">
      <div class="flex items-center gap-2">
          <i data-lucide="layers" class="w-3.5 h-3.5 text-[#284c9a] dark:text-blue-400"></i>
          <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Judul Seksi Card</h4>
      </div>
      <span class="text-[11px] text-slate-400">Info kanan</span>
  </div>
  ```
- **Item List di Dalam Card**:
  Gunakan pemisah `divide-y divide-slate-100 dark:divide-slate-800`, padding per item `py-2 px-3`, hover `hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition`.

---

## 5. Styling Validasi Form Interaktif

**Dilarang keras memakai `Swal.fire` atau `alert()` untuk validasi input form.** Wajib gunakan validasi inline:

1. **Isolasi ID & Selector**:
   - Gunakan suffix pembeda (`_search`, `_create`, `_edit`) agar tidak bentrok dengan form filter di halaman utama.
   - Selalu scope selector di dalam form aktif: `const $form = $("#formModal"); const $input = $form.find("#nama_create");`.
2. **Error State Visual**:
   - Border input: `border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20` (dan `!border-rose-500 !ring-1 !ring-rose-500` pada `.select2-selection`).
   - Icon prefix: ubah `text-slate-400` menjadi `text-rose-500`.
   - Pesan error tepat di bawah field:
     ```html
     <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
         <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
             <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
         </svg>
         <span>Field ini wajib diisi!</span>
     </p>
     ```
   - **Autofokus**: Pindahkan fokus ke field error pertama (`$firstError.focus()`).
3. **Live Cleanup**:
   - Pasang event `$input.on('input change select2:select', ...)` untuk langsung menghapus class error border, warna merah icon prefix, dan elemen `.field-error-msg` saat user mulai memperbaiki input.
4. **Pencegahan Double Submit**:
   - Hanya jika validasi lolos (`!hasError`), disable tombol submit (`prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none')`) dan tampilkan spinner:
     ```html
     <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
         <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
         <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
     </svg>
     <span>Menyimpan...</span>
     ```
   - Untuk tombol cetak/export ke tab baru (`_blank`), gunakan spinner sementara dengan `setTimeout(..., 2500)` untuk mengembalikan tombol ke keadaan normal.

---

## 6. Styling Alert & SweetAlert2

### 6.1. Inline Alert Banner (Dalam Halaman / Modal)
Gunakan card ringkas `rounded-lg border px-3 py-2.5 text-xs flex items-start gap-2.5`:
- **Info**: `bg-blue-50/80 dark:bg-blue-950/30 border-blue-200 dark:border-blue-800/70 text-blue-700 dark:text-blue-300`
- **Success**: `bg-emerald-50/80 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/70 text-emerald-700 dark:text-emerald-300`
- **Warning**: `bg-amber-50/80 dark:bg-amber-950/30 border-amber-200 dark:border-amber-800/70 text-amber-700 dark:text-amber-300`
- **Danger / Error**: `bg-rose-50/80 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/70 text-rose-700 dark:text-rose-300`

### 6.2. Toast Alert (`Swal.fire` + `v2-toast-card`)
- Posisi: `top-end` (`top: 1.25rem; right: 1.25rem; z-index: 99999`), backdrop transparan tanpa blur.
- Bentuk: Solid color card tanpa garis putih (`rounded-xl` / `12px`, `min-width: 300px`, `max-width: 420px`, `padding: 0.85rem 1.15rem`), dilengkapi icon SVG animasi (`stroke-width="2.8"`) + teks judul & pesan singkat.

### 6.3. Modal Konfirmasi SweetAlert2 (`v2-delete-modal`)
Selalu nonaktifkan styling bawaan SweetAlert2 (`buttonsStyling: false`) dan terapkan tombol Tailwind standar (`h-[34px] px-4 rounded-lg text-xs font-bold`):

```javascript
Swal.fire({
    title: 'Hapus Data Ini?',
    text: 'Data yang telah dihapus tidak dapat dipulihkan kembali.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
    reverseButtons: true,
    buttonsStyling: false,
    customClass: {
        popup: 'v2-delete-modal',
        confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
        cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition shadow-2xs cursor-pointer mr-2'
    }
}).then((result) => {
    if (result.isConfirmed) {
        // Eksekusi aksi hapus / submit form
    }
});
```

- **Aturan Tombol SweetAlert2**:
  - Aksi destruktif (Hapus / Reset): `bg-rose-600 hover:bg-rose-700 text-white`.
  - Aksi konfirmasi netral/positif: `bg-[#284c9a] hover:bg-[#1e3a78] text-white`.
  - Tombol Batal: `border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200`.
  - Tombol close (`×`) jika ditampilkan: `rounded-lg` dengan hover `bg-slate-100 dark:bg-slate-800`.
