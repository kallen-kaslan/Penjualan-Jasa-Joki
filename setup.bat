@echo off
REM =============================================
REM Setup Otomatis Struktur Folder Sistem Penjoki
REM =============================================

echo ========================================
echo SETUP SISTEM PENJOKI
echo ========================================
echo.

REM Buat folder utama
echo [1/8] Membuat folder utama...
mkdir admin 2>nul
mkdir user 2>nul
mkdir penjoki 2>nul
mkdir pembayaran 2>nul
mkdir config 2>nul
mkdir lib 2>nul
mkdir views 2>nul
mkdir uploads 2>nul
mkdir assets 2>nul

REM Buat subfolder admin
echo [2/8] Membuat subfolder admin...
type nul > admin\index.php
type nul > admin\penjoki.php
type nul > admin\pemesanan.php
type nul > admin\pembayaran.php
type nul > admin\notifikasi.php

REM Buat subfolder user
echo [3/8] Membuat subfolder user...
type nul > user\index.php
type nul > user\penjoki.php
type nul > user\pesan.php
type nul > user\pesanan.php
type nul > user\rating.php

REM Buat subfolder penjoki
echo [4/8] Membuat subfolder penjoki...
type nul > penjoki\detail.php
type nul > penjoki\list.php

REM Buat subfolder pembayaran
echo [5/8] Membuat subfolder pembayaran...
type nul > pembayaran\upload.php
type nul > pembayaran\validasi.php

REM Buat file config
echo [6/8] Membuat file config...
type nul > config\database.php
type nul > config\menu.json

REM Buat file lib
echo [7/8] Membuat file lib...
type nul > lib\auth.php
type nul > lib\functions.php
type nul > lib\csrf.php

REM Buat folder views
echo [8/8] Membuat folder views...
mkdir views\default 2>nul
type nul > views\default\header.php
type nul > views\default\footer.php
type nul > views\default\sidebar.php
type nul > views\default\topnav.php
type nul > views\default\breadcrumb.php
type nul > views\default\admin_content.php
type nul > views\default\upper_block.php
type nul > views\default\lower_block.php

REM Buat folder assets
mkdir assets\default 2>nul
mkdir assets\default\css 2>nul
mkdir assets\default\js 2>nul
mkdir assets\default\images 2>nul

REM Buat folder uploads
mkdir uploads\bukti_bayar 2>nul
mkdir uploads\hasil_joki 2>nul
mkdir uploads\foto_penjoki 2>nul

REM Buat file root
type nul > index.php
type nul > login.php
type nul > logout.php
type nul > register.php
type nul > .htaccess
type nul > .env

echo.
echo ========================================
echo SETUP SELESAI!
echo ========================================
echo.
echo Struktur folder telah dibuat.
echo Silakan import database: sistem_penjoki.sql
echo Lalu edit config/database.php
echo.
pause