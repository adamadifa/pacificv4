# Panduan Optimasi Server `pacificv4` di aaPanel (Spek 4 Core / 16 GB RAM)

Panduan ini berisi cara **mengecek** apakah tool optimasi sudah terpasang di VPS, **langkah instalasinya** di aaPanel jika belum ada, serta **settingan `.env` & cache Laravel** agar aplikasi cepat dan CPU tidak mudah menyentuh 100%.

---

## 1. Cek Cepat Status Server & Tools (Terminal VPS)

Jalankan perintah berikut di terminal VPS / aaPanel untuk memeriksa kondisi saat ini:

```bash
# 1. Cek ekstensi PHP opcache & redis
php -m | grep -i -E "opcache|redis"

# 2. Cek apakah Redis server aktif (jika terpasang harus jawab: PONG)
redis-cli ping

# 3. Cek apakah Supervisor terpasang & berjalan
which supervisord && supervisorctl status || echo "Supervisor belum terpasang"

# 4. Cek apakah ada queue:work menumpuk atau cron queue
ps aux | grep "queue:work" | grep -v grep
crontab -l | grep -i queue

# 5. Cek ukuran innodb_buffer_pool_size MySQL
mysql -e "SHOW VARIABLES LIKE 'innodb_buffer_pool_size';"

# 6. Cek proses yang paling memakan CPU saat ini
ps aux --sort=-%cpu | head -n 10
```

---

## 2. Langkah Install & Konfigurasi Jika Belum Terpasang

### A. PHP OPcache (Wajib — Paling Berpengaruh ke CPU)
Tanpa OPcache, PHP meng-compile ulang ratusan file Laravel di setiap request.

1. Di aaPanel buka **App Store** → cari **PHP** (versi yang dipakai `pacificv4`, misal PHP 8.2 / 8.3) → klik **Setting**.
2. Masuk tab **Install extensions** → cari **`opcache`** → klik **Install**.
3. Masih di PHP Setting → masuk tab **Configuration** (atau **php.ini**), pastikan nilai berikut aktif:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=256
   opcache.interned_strings_buffer=16
   opcache.max_accelerated_files=20000
   opcache.validate_timestamps=1
   opcache.revalidate_freq=2
   ```
4. Klik **Save**, lalu **Restart** service PHP.
5. Verifikasi di terminal: `php -m | grep -i opcache` → harus muncul `Zend OPcache`.

---

### B. Redis + Ekstensi PHP `redis` (Untuk Cache & Session Cepat)
Memindahkan `CACHE_DRIVER` dan `SESSION_DRIVER` dari `file` ke `redis` menghilangkan ribuan baca-tulis file kecil di disk.

1. Di aaPanel buka **App Store** → cari **Redis** → klik **Install**.
2. Setelah selesai, buka **App Store** → **PHP (versi Anda)** → **Setting** → tab **Install extensions** → cari **`redis`** → klik **Install**.
3. **Restart** service PHP.
4. Verifikasi di terminal:
   ```bash
   redis-cli ping          # harus keluar: PONG
   php -m | grep -i redis  # harus keluar: redis
   ```

---

### C. Queue Worker (Cegah Cron Menumpuk & CPU 100%)
Jika `queue:work` dijalankan tiap menit lewat cron **tanpa** batas waktu/stop, proses akan menumpuk dan polling database terus-menerus.

#### Opsi 1 (Disarankan): Pakai **Supervisor**
1. Di aaPanel buka **App Store** → cari **Supervisor** → klik **Install**.
2. Buka **Supervisor** → **Add Daemon**:
   * **Name:** `pacificv4-worker`
   * **Run User:** `www`
   * **Run Dir:** `/www/wwwroot/pacificv4`
   * **Start Command:**
     ```bash
     php artisan queue:work --sleep=3 --tries=3 --max-time=3600
     ```
   * **Processes:** `1` (atau `2` jika antrean sangat padat)
3. **Hapus / nonaktifkan cron `queue:work` yang lama** agar tidak berjalan ganda.

#### Opsi 2: Jika Tetap Pakai **Cron**
Ubah perintah cron `queue:work` menjadi:
```bash
cd /www/wwwroot/pacificv4 && php artisan queue:work --stop-when-empty --max-time=55 --sleep=3 --tries=3
```
Flag `--stop-when-empty` membuat worker langsung berhenti begitu antrean kosong sehingga tidak menumpuk.

---

### D. Optimasi MySQL (Untuk RAM 16 GB)
Default MySQL hanya memakai `128M` RAM untuk cache tabel/index (`innodb_buffer_pool_size`).

1. Di aaPanel buka **App Store** → **MySQL** → **Setting** → tab **Optimization** (atau **Configuration**).
2. Sesuaikan untuk server 16 GB RAM:
   ```ini
   innodb_buffer_pool_size = 4G
   innodb_buffer_pool_instances = 4
   ```
3. **Save** dan **Restart** MySQL.

---

### E. Optimasi PHP-FPM (Untuk 4 Core / 16 GB)
1. Buka **App Store** → **PHP** → **Setting** → tab **Performance Tuning**.
2. Setelan yang seimbang untuk 4 Core / 16 GB:
   * **Concurrency scheme:** `Dynamic`
   * `max_children`: `40` (sampai `60`)
   * `start_servers`: `8`
   * `min_spare_servers`: `5`
   * `max_spare_servers`: `15`
3. **Save** dan **Restart** PHP.

---

## 3. Settingan `.env` Production `pacificv4`

Pastikan baris berikut sudah disesuaikan di `/www/wwwroot/pacificv4/.env`:

```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error

DB_HOST=127.0.0.1

# Gunakan redis setelah Redis & ekstensi php-redis terpasang
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=database
```

> **Catatan:** Jika Redis **belum** dipasang, biarkan `CACHE_DRIVER=file` dan `SESSION_DRIVER=file` terlebih dahulu. Jangan set `redis` sebelum `redis-cli ping` menjawab `PONG` dan `php -m | grep redis` muncul, agar tidak error 500.

---

## 4. Aktifkan Cache Laravel & Verifikasi Akhir

Jalankan di terminal folder `pacificv4` (`/www/wwwroot/pacificv4`):

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan permission:cache-reset
php artisan queue:restart
```

*(Setiap kali nanti Anda mengubah `.env` atau pull update route/view baru, jalankan kembali perintah di atas.)*
