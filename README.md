# Marketplace Produk UMKM Desa

Platform jual-beli online berbahasa Indonesia untuk produk UMKM desa (makanan olahan, kerajinan tangan, hasil pertanian, minuman herbal, dan oleh-oleh desa) yang dibangun dengan **Laravel**, **Livewire**, **Tailwind CSS**, dan **Filament**.

## Fitur Utama & Tambahan Wajib
- **Peran Pengguna (Spatie Permission)**: `pembeli`, `penjual`, `admin`.
- **Antarmuka Pembeli (Mobile-First, Palet Earthy)**: Beranda, Katalog (cari/filter kategori/tipe produksi/sorting harga), Detail Produk + tombol **Pesan via WhatsApp**, Profil Toko, Keranjang per Toko, Checkout, Lacak Pesanan, Notifikasi, dan Ulasan/Rating.
- **Panel Penjual (`/penjual`) & Panel Admin Desa (`/admin`)** berbasis **Filament**.
- **Kompresi Foto Otomatis** menggunakan **Intervention Image** (WebP ringan untuk koneksi lambat).
- **1. Pengantaran & Ambil di Tempat**: Ekspedisi (ongkir manual penjual / opsional RajaOngkir + input resi), Antar Kurir Desa (tarif flat per zona), dan Ambil di Tempat (tanpa ongkir, jadwal slot, kode pengambilan `AMB-XXXXX`, serta halaman verifikasi serah terima).
- **2. Pelacakan Status Produksi**: Produk ready stock vs dibuat sesuai pesanan (MTO) + estimasi selesai, tahapan produksi kustom per toko/produk (template 5 tahap default), tombol 1-klik update tahap + catatan & foto progres, Event/Listener notifikasi (`database`, `mail`, dan stub `WhatsAppChannel`).
- **3. Etalase Produk Musiman**: Etalase global oleh admin, pengajuan produk oleh penjual + persetujuan admin, tampil otomatis di beranda sesuai periode (`starts_at` – `ends_at`), halaman khusus `/etalase/{slug}` dengan hitung mundur.
- **4. Kunci Akun 3x Gagal Login**: Penghitungan di sisi server (publik & Filament), pesan generik agar tidak membocorkan email terdaftar, kunci pada gagal ke-3 dengan pesan *"Akun terkunci. Hubungi admin desa untuk membuka akses."*, halaman Admin **Akun Terkunci** (Buka Kunci & Reset Password), pencatatan lengkap di `audit_logs`, dan jalur pemulihan darurat CLI `php artisan user:unlock {email}`.
- **5. Pembayaran QRIS (Statis & Dinamis) dan Tunai**: QRIS statis (upload QRIS toko + upload bukti bayar + konfirmasi), QRIS dinamis melalui interface `App\Contracts\PaymentGateway` (implementasi default `MidtransQrisGateway` sandbox + webhook verifikasi signature SHA512 & idempotent), Tunai (khusus ambil di tempat & kurir desa), dan Scheduler `payments:expire` untuk kedaluwarsa otomatis + pengembalian stok.

---

## Setup Lokal

### Prasyarat
- PHP 8.2+ (ekstensi `gd`, `intl`, `pdo_mysql`, `mbstring`, `zip`, `bcmath`)
- Composer 2.x
- MySQL 8.0+ / MariaDB
- Node.js 20+ (opsional jika ingin kompilasi aset Vite lokal)

### Cara Cepat di Windows + Laragon (1-Klik)
1. Download ZIP dari GitHub lalu ekstrak ke `C:\laragon\www\umkm-desa`.
2. Buka **Laragon** dan klik **Start All** (pastikan MySQL aktif).
3. Klik 2x file **`setup-laragon.bat`** di dalam folder proyek (otomatis menjalankan `composer install`, membuat `.env`, `key:generate`, `storage:link`, membuat database `umkm_desa`, dan `migrate --seed`).
4. Buka `http://umkm-desa.test` (atau jalankan `php artisan serve` untuk `http://127.0.0.1:8000`).

### Langkah Instalasi Manual
1. Masuk ke folder proyek dan salin `.env`:
   ```bash
   cd umkm-desa
   cp .env.example .env
   ```
2. Sesuaikan koneksi database MySQL pada `.env` (buat database `umkm_desa` terlebih dahulu).
3. Pasang dependensi & buat application key:
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   php artisan filament:assets
   ```
4. Jalankan migrasi & seeder contoh (3 toko, 12 produk, 1 etalase musiman aktif, 1 akun terkunci):
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

### Akun Demo (Hasil Seeder)
| Peran | Email | Kata Sandi | Panel / Akses |
|---|---|---|---|
| Admin Desa | `admin@desa.test` | `password` | `/admin` |
| Penjual 1 (Bu Sari) | `sari@umkm.test` | `password` | `/penjual` |
| Penjual 2 (Pak Hendra) | `hendra@umkm.test` | `password` | `/penjual` |
| Penjual 3 (Lereng Asri) | `asri@umkm.test` | `password` | `/penjual` |
| Pembeli | `pembeli@desa.test` | `password` | `/` |
| Demo Akun Terkunci | `terkunci@desa.test` | `password` | Terkunci (uji buka kunci di `/admin`) |

### Pemulihan Darurat Akun Admin Terkunci
Jika akun admin sendiri terkunci, buka langsung melalui terminal server:
```bash
php artisan user:unlock admin@desa.test
# Opsional sekaligus reset password:
php artisan user:unlock admin@desa.test --password=PasswordBaru123
```

---

## Konfigurasi Payment Sandbox (Midtrans QRIS)
1. Daftar akun **Midtrans Sandbox** di https://dashboard.sandbox.midtrans.com.
2. Ambil `Server Key`, `Client Key`, dan `Merchant ID`, lalu isi pada `.env`:
   ```env
   PAYMENT_GATEWAY_DRIVER=midtrans
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxx
   MIDTRANS_MERCHANT_ID=Gxxxxxxxxx
   ```
3. Atur **Payment Notification URL (Webhook)** di dashboard Midtrans Sandbox ke:
   ```text
   https://domain-anda.com/webhooks/payments/midtrans
   ```
   *(Untuk pengujian lokal, gunakan tunnel seperti ngrok atau jalankan `php artisan test --filter=PaymentWebhookTest`.)*
4. **Mengganti Provider (mis. ke Xendit)**: buat class baru yang mengimplementasikan `App\Contracts\PaymentGateway` lalu ubah binding di `app/Providers/AppServiceProvider.php`.

---

## Menjalankan Automated Tests
```bash
php artisan test
```
Test kritis yang tersedia:
- `tests/Feature/AuthLockoutTest.php` — 3x gagal login, pesan terkunci, pencegahan bocor email, reset counter, audit log, dan `user:unlock`.
- `tests/Feature/PaymentWebhookTest.php` — verifikasi signature webhook, idempotency, dan scheduler kedaluwarsa + pengembalian stok.
- `tests/Feature/StockDecrementTest.php` — pengurangan stok atomik (`lockForUpdate`) untuk mencegah dua pembeli memesan stok terakhir bersamaan & pembatasan tunai pada ekspedisi.
- `tests/Feature/SeasonalCollectionVisibilityTest.php` — visibilitas otomatis etalase musiman berdasarkan tanggal & status persetujuan produk.

---

## Panduan Deploy (VPS & Shared Hosting)

### A. VPS (Ubuntu + Nginx + Supervisor)
1. Upload kode, jalankan `composer install --no-dev --optimize-autoloader`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, `php artisan storage:link`.
2. Arahkan Nginx `root` ke `/var/www/umkm-desa/public`.
3. Tambahkan **Cron Scheduler** (`crontab -e`):
   ```cron
   * * * * * cd /var/www/umkm-desa && php artisan schedule:run >> /dev/null 2>&1
   ```
4. Jalankan **Queue Worker** dengan Supervisor (`/etc/supervisor/conf.d/umkm-worker.conf`):
   ```ini
   [program:umkm-worker]
   command=php /var/www/umkm-desa/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
   autostart=true
   autorestart=true
   user=www-data
   numprocs=1
   redirect_stderr=true
   stdout_logfile=/var/www/umkm-desa/storage/logs/worker.log
   ```

### B. Shared Hosting (cPanel)
1. Upload proyek ke folder di atas `public_html`, lalu arahkan document root (atau symlink `public`) ke `public_html`.
2. Set `.env` dengan `APP_ENV=production`, `APP_DEBUG=false`, dan kredensial MySQL hosting.
3. Tambahkan 2 **Cron Jobs** di cPanel:
   - **Scheduler (setiap menit)**:
     ```cron
     * * * * * /usr/local/bin/php /home/USER/umkm-desa/artisan schedule:run >> /dev/null 2>&1
     ```
   - **Queue Worker (setiap menit, berhenti otomatis setelah antrean kosong)**:
     ```cron
     * * * * * /usr/local/bin/php /home/USER/umkm-desa/artisan queue:work database --stop-when-empty --tries=3 >> /dev/null 2>&1
     ```
