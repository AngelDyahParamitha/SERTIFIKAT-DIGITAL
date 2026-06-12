@echo off
chcp 65001 >nul
title Setup & Jalankan Sertifikat Digital

set PHP=C:\xampp\php\php.exe
set COMPOSER=C:\Users\rudiy\AppData\Roaming\Composer\latest.phar
set MYSQL=C:\xampp\mysql\bin\mysql.exe
set NODE=node

echo.
echo ============================================
echo   SERTIFIKAT DIGITAL - Setup Otomatis
echo ============================================
echo.

:: 1. Cek PHP
%PHP% -v >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP tidak ditemukan di %PHP%
    pause & exit /b 1
)
echo [OK] PHP ditemukan

:: 2. Cek MySQL bisa diakses
%MYSQL% -u root -e "SELECT 1;" >nul 2>&1
if errorlevel 1 (
    echo [PERINGATAN] MySQL belum running atau password root dibutuhkan.
    echo             Pastikan XAMPP ^> MySQL sudah distart terlebih dahulu.
    echo             Lalu jalankan ulang script ini.
    pause & exit /b 1
)
echo [OK] MySQL bisa diakses

:: 3. Setup database dari SQL file
echo.
echo [1/5] Membuat database dan tabel...
%MYSQL% -u root < database_setup.sql
if errorlevel 1 (
    echo [ERROR] Gagal menjalankan database_setup.sql
    pause & exit /b 1
)
echo [OK] Database berhasil dibuat

:: 4. Install npm dependencies jika belum ada
if not exist "node_modules" (
    echo.
    echo [2/5] Install npm dependencies...
    npm install
    if errorlevel 1 (
        echo [ERROR] npm install gagal
        pause & exit /b 1
    )
    echo [OK] npm dependencies terinstall
) else (
    echo [2/5] node_modules sudah ada, skip npm install
)

:: 5. Build Vite assets
echo.
echo [3/5] Build frontend assets ^(Vite^)...
npm run build
if errorlevel 1 (
    echo [ERROR] npm run build gagal
    pause & exit /b 1
)
echo [OK] Assets berhasil di-build

:: 6. Generate APP_KEY jika belum ada
echo.
echo [4/5] Cek APP_KEY...
%PHP% artisan key:generate --no-interaction
echo [OK] APP_KEY siap

:: 7. Buat symlink storage
echo.
echo [5/5] Setup storage symlink...
%PHP% artisan storage:link --no-interaction 2>nul
echo [OK] Storage siap

echo.
echo ============================================
echo   SETUP SELESAI!
echo ============================================
echo.
echo   Database   : db_sertifikat_digital
echo   Login      : admin@pln.co.id
echo   Password   : admin123
echo.
echo   Sekarang jalankan: run_server.bat
echo ============================================
echo.
pause
