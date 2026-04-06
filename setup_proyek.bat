@echo off
setlocal enabledelayedexpansion

echo [1/7] Memasang dependencies PHP (Composer)...
call composer install
if %ERRORLEVEL% neq 0 (
    echo [ERROR] Gagal memasang dependencies PHP. Coba 'composer update'.
    exit /b %ERRORLEVEL%
)

echo [2/7] Memasang dependencies JavaScript (NPM)...
if exist "C:\Program Files\nodejs\npm.cmd" (
    call "C:\Program Files\nodejs\npm.cmd" install
) else (
    call npm install
)

echo [3/7] Membuat Application Key...
if not exist .env (
    copy .env.example .env
)
call php artisan key:generate

echo [4/7] Menyiapkan Database...
set MYSQL_BIN="C:\xampp\mysql\bin\mysql.exe"
if not exist %MYSQL_BIN% set MYSQL_BIN=mysql
%MYSQL_BIN% -u root -e "CREATE DATABASE IF NOT EXISTS perindustrial_bskji;"

echo [5/7] Menjalankan Migrasi Laravel...
call php artisan migrate --force

echo [6/7] Memperbaiki file SQL Legacy...
call php fix_sql.php

echo [7/7] Mengimpor Data Legacy...
echo Mengimpor data_kerjasama_bskji.sql...
%MYSQL_BIN% -u root perindustrial_bskji < data_kerjasama_bskji.sql
echo Mengimpor data_indeks_fixed.sql...
%MYSQL_BIN% -u root perindustrial_bskji < data_indeks_fixed.sql

echo.
echo ========================================================
echo SETUP SELESAI!
echo Silakan jalankan perintah: npm run start-all
echo ========================================================
pause
    %MYSQL_BIN% -u root perindustrial_bskji < data_indeks.sql
) else (
    mysql -u root perindustrial_bskji < data_kerjasama_bskji.sql
    mysql -u root perindustrial_bskji < data_indeks.sql
)

echo [DONE] Setup selesai!
echo Anda sekarang bisa menjalankan "jalankan.bat" untuk memulai aplikasi.
pause
