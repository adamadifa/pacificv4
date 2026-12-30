# Panduan Migrasi & Seeder Server (Update Desember 2026)

Dokumen ini berisi daftar migration dan seeder yang perlu dijalankan di server setelah `git pull` untuk update fitur **Program Ikatan 2027**, **Pencairan Program Ikatan 2027**, **Config Approval Pengajuan Izin**, serta update Desember sebelumnya.

---

## 1. Jalankan Migrasi Database

```bash
php artisan migrate
```

Migrasi baru yang akan dijalankan:
- `2026_12_29_093000_create_mkt_ikatan_2027_tables.php` (`mkt_ikatan_2027`, `mkt_ikatan_detail_2027`)
- `2026_12_29_094000_create_mkt_ikatan_2027_skema_tables.php` (`mkt_ikatan_2027_tier`, `mkt_ikatan_2027_reward_matrix`)
- `2026_12_29_094500_add_tier_id_to_mkt_ikatan_detail_2027_table.php` (kolom `tier_id` di `mkt_ikatan_detail_2027`)
- `2026_12_29_144000_create_mkt_pencairan_ikatan_2027_tables.php` (`marketing_pencairan_ikatan_2027`, `marketing_pencairan_ikatan_detail_2027`)
- `2026_12_30_081500_create_hrd_izin_approval_config_tables.php` (`hrd_izin_config_approval` + kolom `posisi_ajuan` & `approval_history` di 8 tabel `hrd_izin*`)

---

## 2. Jalankan Seeder Fitur Terbaru (29 – 30 Des 2026)

Semua seeder menggunakan `firstOrCreate` / `updateOrCreate` sehingga aman dijalankan ulang (idempotent).

```bash
php artisan db:seed --class=ProgramIkatan2027PermissionSeeder
php artisan db:seed --class=ProgramIkatan2027SkemaSeeder
php artisan db:seed --class=PencairanProgramIkatan2027PermissionSeeder
php artisan db:seed --class=IzinApprovalConfigPermissionSeeder
```

Ringkasan fungsi masing-masing seeder:
- `ProgramIkatan2027PermissionSeeder`: membuat master `PRIK271` di `program_ikatan` dan permission `programikatan2027.*`
- `ProgramIkatan2027SkemaSeeder`: mengisi default 13 tier baseline dan matriks reward 2027
- `PencairanProgramIkatan2027PermissionSeeder`: membuat permission `pencairanprogramikatan2027.*`
- `IzinApprovalConfigPermissionSeeder`: membuat permission `pengajuanizin.config.*`

---

## 3. Seeder Fitur Desember Sebelumnya (Opsional)

Jalankan perintah berikut jika di server belum pernah dijalankan:

```bash
php artisan db:seed --class=ResetlimitkreditPermissionSeeder
php artisan db:seed --class=ImportKomponenGajiPermissionSeeder
```

---

## 4. Reset Cache Permission & Aplikasi

Wajib dijalankan setelah selesai seeding:

```bash
php artisan permission:cache-reset
php artisan optimize:clear
```
