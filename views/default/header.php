<?php
/**
 * Header Template
 * Header yang digunakan di semua halaman
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../lib/csrf.php';

$pageTitle = $pageTitle ?? 'Sistem Penjoki';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= clean($pageTitle) ?> - Sistem Penjoki</title>
    
    <?= csrfMeta() ?>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --sidebar-open: 260px;
            --sidebar-close: 80px;
        }

        /* ===============================
        BODY
        =============================== */
        body {
            margin-left: 80px;
            transition: margin-left 0.35s ease;
        }
        /* topnav */
        .topnav {
            position: relative !important;
            top: auto !important;
            z-index: 10;
        }
        /* ===============================
        SIDEBAR
        =============================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-close);
            height: 100vh;
            background: linear-gradient(180deg, #4e73df, #224abe);
            transition: width 0.3s ease;
            overflow-x: hidden;
            z-index: 1000;
        }

        .sidebar:hover {
            width: var(--sidebar-open);
        }

        /* ===============================
        BRAND
        =============================== */
        .sidebar-heading {
            height: 80px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }

        .sidebar-brand i {
            font-size: 1.6rem;
            min-width: 28px;
            text-align: center;
        }

        /* ===============================
        TEXT (HIDDEN DEFAULT)
        =============================== */
        .menu-text,
        .brand-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.2s ease, width 0.2s ease;
        }

        .sidebar:hover .menu-text,
        .sidebar:hover .brand-text {
            opacity: 1;
            width: auto;
        }

        /* ===============================
        NAV
        =============================== */
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 12px;
            color: rgba(255,255,255,0.9);
        }

        .sidebar:hover .nav-link {
            justify-content: flex-start;
            padding-left: 20px;
        }

        .sidebar .nav-link i {
            min-width: 24px;
            text-align: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">