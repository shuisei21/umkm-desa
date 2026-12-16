@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"

echo ============================================================
echo   Setup Otomatis - Marketplace Produk UMKM Desa (KOPDES)
echo ============================================================
echo.

where php >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP tidak ditemukan di PATH.
    echo Jalankan file ini dari Terminal Laragon atau pastikan PHP Laragon ada di PATH.
    pause
    exit /b 1
)

where composer >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Composer tidak ditemukan di PATH.
    echo Jalankan file ini dari Terminal Laragon.
    pause
    exit /b 1
)

echo [1/6] Memeriksa file .env ...
if not exist ".env" (
    copy ".env.example" ".env" >nul
    echo       File .env dibuat dari .env.example.
) else (
    echo       File .env sudah ada, dilewati.
)

echo.
echo [2/6] Menginstal dependensi Composer (vendor/) ...
call composer install --no-interaction
if errorlevel 1 (
    echo [ERROR] Gagal menjalankan composer install. Pastikan koneksi internet aktif.
    pause
    exit /b 1
)

echo.
echo [3/6] Membuat APP_KEY, storage:link, dan aset Filament ...
call php artisan key:generate --ansi
call php artisan storage:link
call php artisan filament:assets

echo.
echo [4/6] Membuat database MySQL umkm_desa (pastikan MySQL di Laragon sudah Start) ...
where mysql >nul 2>&1
if not errorlevel 1 (
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS umkm_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
)

echo.
echo [5/6] Menjalankan migrasi database dan data demo ...
call php artisan migrate --seed --force
if errorlevel 1 (
    echo.
    echo [PERINGATAN] Migrasi gagal. Pastikan Laragon (MySQL) sudah klik "Start All"
    echo dan database "umkm_desa" tersedia, lalu jalankan ulang setup-laragon.bat.
    pause
    exit /b 1
)

echo.
echo [6/6] Membersihkan cache ...
call php artisan optimize:clear

echo.
echo ============================================================
echo   SELESAI! Aplikasi siap dijalankan.
echo ============================================================
echo   URL Laragon : http://umkm-desa.test
echo   Atau jalankan: php artisan serve  (http://127.0.0.1:8000)
echo.
echo   Akun Demo (password semua akun: password):
echo   - Admin Desa : admin@desa.test     (/admin)
echo   - Penjual    : sari@umkm.test      (/penjual)
echo   - Pembeli    : pembeli@desa.test   (/)
echo   - Terkunci   : terkunci@desa.test  (demo buka kunci di /admin)
echo ============================================================
echo.
pause
