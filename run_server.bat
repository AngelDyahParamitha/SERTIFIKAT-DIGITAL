@echo off
chcp 65001 >nul
title Sertifikat Digital - Server

set PHP=C:\xampp\php\php.exe

echo.
echo ============================================
echo   SERTIFIKAT DIGITAL - Menjalankan Server
echo ============================================
echo.
echo   URL   : http://localhost:8000
echo   Login : admin.sdm@gmail.com / admin123
echo.
echo   Tekan Ctrl+C untuk stop server
echo ============================================
echo.

echo Mengaktifkan Sistem Email Otomatis (Cron Job) di latar belakang...
start /B %PHP% artisan schedule:work > nul 2>&1

%PHP% artisan serve --host=127.0.0.1 --port=8000
