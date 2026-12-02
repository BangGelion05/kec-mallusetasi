@echo off
title Akses Website Kecamatan Mallusetasi dari HP (Mobile)
echo ======================================================================
echo    MEMBUKA AKSES WEBSITE KECAMATAN MALLUSETASI UNTUK HP (MOBILE)
echo ======================================================================
echo.
echo Pastikan Laragon / Apache / PHP Artisan Serve sudah aktif.
echo Sedang membuat tautan online publik yang aman (HTTPS)...
echo.
echo Silakan salin atau ketik link "trycloudflare.com" yang muncul di bawah
echo ke browser Google Chrome / Safari di HP Anda!
echo.
echo ======================================================================
echo.

if exist "C:\laragon\bin\cloudflared.exe" (
    "C:\laragon\bin\cloudflared.exe" tunnel --url http://127.0.0.1:8000
) else (
    echo Cloudflared tidak ditemukan di C:\laragon\bin\cloudflared.exe!
    pause
)
