# Panduan Deploy `pacificv4` (V2 Tailwind) ke Server Utama

Panduan ini berisi urutan langkah aman untuk mendorong perubahan branch **`v2-tailwind`** ke server utama (production), termasuk daftar **migration**, **seeder permission**, dan **`.env`** yang perlu dijalankan.

---

## Tahap 1 — Commit & Push dari Komputer Lokal

Pastikan seluruh perubahan terbaru di branch `v2-tailwind` sudah di-commit dan di-push ke repository:

```bash
cd "/Users/mac/Adam Adifa/Pacific/Portal/pacificv4"
git status
git add .
git commit -m "Update V2 Tailwind, WA Gateway Aida, Landingpage API, & Permission Seeders"
git push origin v2-tailwind
```

> **Catatan:** Jika server utama menarik dari branch `main` (bukan `v2-tailwind`), merge dulu `v2-tailwind` ke `main` lalu push `main`:
> ```bash
> git checkout main
> git pull origin main
> git merge v2-tailwind
> git push origin main
> ```

---

## Tahap 2 — Backup Database di Server Utama (Wajib)

Masuk ke terminal VPS/aaPanel server utama, lalu backup database sebelum menjalankan `migrate` atau `db:seed`:

```bash
mysqldump -u USER_DB -p NAMA_DB > ~/backup_pacificv4_$(date +%Y%m%d_%H%M).sql
```
*(Atau gunakan fitur Backup Database di dashboard aaPanel.)*

---

## Tahap 3 — Pull Kode & Build Asset di Server Utama

Masuk ke direktori `pacificv4` di server (misalnya `/www/wwwroot/pacificv4`):

```bash
cd /www/wwwroot/pacificv4

# Tarik kode terbaru (sesuaikan branch: main atau v2-tailwind)
git pull origin main

# Install dependency PHP (production)
composer install --no-dev --optimize-autoloader

# Build asset Vite V2 (jika public/build tidak ikut di git)
npm install
npm run build
```

> Pastikan tidak ada file `public/hot` di server:
> ```bash
> rm -f public/hot
> ```

---

## Tahap 4 — Update `.env` di Server Utama

Tambahkan / pastikan variabel berikut ada di `.env` server utama:

```env
# WA Gateway (Aida / aidabot)
WA_GATEWAY_URL=http://127.0.0.1:3000
WA_GATEWAY_API_KEY=ISI_KEY_SAMA_DENGAN_AIDABOT
WA_GATEWAY_SENDER=628xxxxxxxxxx

# Webhook Secret untuk menerima pengaduan (/komplain) dari landingpage
# Wajib sama dengan PACIFIC_WEBHOOK_SECRET di landingpage/.env
WA_WEBHOOK_SECRET=token_secret_pacific_wa_cs_2026
```
*(Jika `aidabot` di VPS memakai port lain misal `3005`, sesuaikan `WA_GATEWAY_URL=http://127.0.0.1:3005`.)*

---

## Tahap 5 — Jalankan Migration & Seeder V2

### 1. Migration
Jalankan migrasi terbaru (termasuk tabel `marketing_fpb`, `marketing_pengiriman_driver`, dan alter `wa_komplain_pelanggans`):

```bash
php artisan migrate --force
```

### 2. Seeder Permission yang Harus Dijalankan
Jalankan seeder permission baru berikut satu per satu (`--force` wajib di environment `production`):

```bash
# 1. Permission FPB
php artisan db:seed --class=FpbPermissionSeeder --force

# 2. Permission Pengiriman Driver
php artisan db:seed --class=PengirimanDriverPermissionSeeder --force

# 3. Permission Komplain WA (assign ke super admin & gm administrasi)
php artisan db:seed --class=WaKomplainPermissionSeeder --force

# 4. Permission Menu E-letter (assign ke super admin & gm administrasi)
php artisan db:seed --class=EletterPermissionSeeder --force
```

*(Opsional jika modul Arus Kas baru ditambahkan setelah deploy terakhir)*:
```bash
php artisan db:seed --class=Aruskaspermissionseeder --force
```

---

## Tahap 6 — Bersihkan Cache & Restart Queue

Jalankan seluruh perintah berikut agar konfigurasi `.env`, route, view Blade, permission Spatie, dan cron worker memakai versi terbaru:

```bash
php artisan optimize:clear
php artisan permission:cache-reset
php artisan queue:restart
```

*(Opsional untuk performa production setelah semua aman)*:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Tahap 7 — Verifikasi Pasca-Deploy

1. **Tampilan V2 & Login:** Buka website utama → pastikan default **Light Mode**, splash screen hanya muncul sekali, dan sidebar menampilkan menu **Komplain WA** & **E-letter** (untuk `super admin` / `gm administrasi`).
2. **Storage Link:** Pastikan `php artisan storage:link` sudah aktif agar foto Aktifitas SMM & lampiran dapat diakses.
3. **API Landingpage:** Uji `curl https://app.portalmp.com/api/landingpage/products` dan `/api/landingpage/cabang` mengembalikan `"success": true`.
4. **Queue & WA Gateway:** Coba kirim Aktifitas SMM / Broadcast Tagihan dan pantau `storage/logs/laravel.log` untuk memastikan WA terkirim lewat `aidabot`.
