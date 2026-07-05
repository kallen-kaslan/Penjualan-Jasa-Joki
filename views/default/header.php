<?php
/**
 * Header Template — Dark Gaming Theme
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
    <title><?= clean($pageTitle) ?> — Karen Gaming</title>
    <?= csrfMeta() ?>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
    /* ═══════════════════════════════════════════════
       DESIGN SYSTEM — Dark Navy Gaming
    ═══════════════════════════════════════════════ */
    :root {
        --navy-900: #0a0e1a;
        --navy-800: #0d1226;
        --navy-700: #111827;
        --navy-600: #1a2238;
        --navy-500: #1e2d4a;
        --navy-400: #243352;
        --accent:   #4f7fff;
        --accent-2: #7c5cfc;
        --accent-g: linear-gradient(135deg, #4f7fff 0%, #7c5cfc 100%);
        --success:  #22c55e;
        --warning:  #f59e0b;
        --danger:   #ef4444;
        --info:     #38bdf8;
        --text-1:   #f1f5f9;
        --text-2:   #94a3b8;
        --text-3:   #64748b;
        --border:   rgba(255,255,255,0.06);
        --glass:    rgba(255,255,255,0.04);
        --glass-2:  rgba(255,255,255,0.08);
        --radius:   14px;
        --radius-sm:8px;
        --sidebar-w:72px;
        --sidebar-open:240px;
        --transition: 0.25s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--navy-800);
        color: var(--text-1);
        margin-left: var(--sidebar-w);
        transition: margin-left var(--transition);
        min-height: 100vh;
    }

    /* ─── SCROLLBAR ─── */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: var(--navy-800); }
    ::-webkit-scrollbar-thumb { background: var(--navy-400); border-radius: 99px; }

    /* ─── SIDEBAR ─── */
    .sidebar {
        position: fixed;
        top: 0; left: 0;
        width: var(--sidebar-w);
        height: 100vh;
        background: var(--navy-900);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: width var(--transition);
        z-index: 1050;
    }
    .sidebar:hover { width: var(--sidebar-open); }
    .sidebar:hover ~ #page-content-wrapper,
    .sidebar:hover ~ * body { margin-left: var(--sidebar-open); }

    .sidebar-heading {
        height: 64px;
        display: flex;
        align-items: center;
        padding: 0 20px;
        border-bottom: 1px solid var(--border);
        flex-shrink: 0;
        gap: 12px;
    }
    .sidebar-logo-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        background: var(--accent-g);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; color: #fff;
    }
    .sidebar-brand-text {
        font-family: 'Oxanium', sans-serif;
        font-weight: 700; font-size: 1rem;
        color: var(--text-1);
        white-space: nowrap;
        opacity: 0; width: 0;
        overflow: hidden;
        transition: opacity var(--transition), width var(--transition);
    }
    .sidebar:hover .sidebar-brand-text { opacity: 1; width: auto; }

    .sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 12px 0; }
    .sidebar-nav::-webkit-scrollbar { width: 0; }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 20px;
        color: var(--text-2);
        border-radius: 0;
        white-space: nowrap;
        transition: all var(--transition);
        position: relative;
    }
    .sidebar .nav-link i {
        font-size: 1rem;
        width: 20px; text-align: center; flex-shrink: 0;
    }
    .sidebar .nav-link .menu-text {
        opacity: 0; width: 0; overflow: hidden;
        transition: opacity var(--transition), width var(--transition);
        font-size: 0.875rem; font-weight: 500;
    }
    .sidebar:hover .nav-link .menu-text { opacity: 1; width: auto; }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        color: var(--text-1);
        background: var(--glass-2);
    }
    .sidebar .nav-link.active {
        color: var(--accent);
        border-left: 3px solid var(--accent);
    }
    .sidebar .nav-link.active i { color: var(--accent); }

    .sidebar-badge {
        margin-left: auto;
        background: var(--danger);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        border-radius: 99px;
        padding: 1px 6px;
        flex-shrink: 0;
        opacity: 0;
        transition: opacity var(--transition);
    }
    .sidebar:hover .sidebar-badge { opacity: 1; }

    .sidebar-logout {
        border-top: 1px solid var(--border);
        padding: 12px 0;
        flex-shrink: 0;
    }
    .sidebar-logout .nav-link { color: var(--danger) !important; }
    .sidebar-logout .nav-link:hover { background: rgba(239,68,68,.1) !important; }

    /* ─── TOPNAV ─── */
    .topnav {
        height: 64px;
        background: var(--navy-700);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        padding: 0 24px;
        position: sticky;
        top: 0;
        z-index: 100;
        gap: 12px;
    }
    .topnav-brand {
        font-family: 'Oxanium', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-3);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .topnav-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
    .topnav-avatar {
        width: 36px; height: 36px;
        background: var(--accent-g);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 700; color: #fff;
        cursor: pointer;
    }

    /* ─── CARDS ─── */
    .card {
        background: var(--navy-600);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--text-1);
        box-shadow: 0 4px 24px rgba(0,0,0,.25);
    }
    .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-1);
        padding: 14px 18px;
    }
    .card-body { padding: 18px; }

    /* Stat Cards */
    .stat-card {
        background: var(--navy-600);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform var(--transition), box-shadow var(--transition);
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,.35); }
    .stat-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; flex-shrink: 0;
    }
    .stat-icon.blue   { background: rgba(79,127,255,.15); color: var(--accent); }
    .stat-icon.green  { background: rgba(34,197,94,.15);  color: var(--success); }
    .stat-icon.yellow { background: rgba(245,158,11,.15); color: var(--warning); }
    .stat-icon.purple { background: rgba(124,92,252,.15); color: var(--accent-2); }
    .stat-info .label { font-size: 0.75rem; color: var(--text-2); text-transform: uppercase; letter-spacing: .05em; font-weight: 600; }
    .stat-info .value { font-family: 'Oxanium', sans-serif; font-size: 1.6rem; font-weight: 700; line-height: 1.2; }

    /* ─── TABLE ─── */
    .table { color: var(--text-1); }
    .table thead th {
        background: var(--navy-700);
        border: none;
        color: var(--text-2);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        font-weight: 600;
        padding: 10px 12px;
    }
    .table td { border-color: var(--border); color: var(--text-1); vertical-align: middle; font-size: 0.875rem; }
    .table-hover tbody tr:hover { background: var(--glass); }
    .table-bordered td, .table-bordered th { border-color: var(--border); }
    .table-borderless td { border: none; }
    .thead-light th { background: var(--navy-700) !important; color: var(--text-2) !important; border-color: var(--border) !important; }

    /* ─── BADGES ─── */
    .badge { font-size: 0.7rem; font-weight: 600; padding: 4px 8px; border-radius: 6px; }
    .badge-warning  { background: rgba(245,158,11,.2)  !important; color: var(--warning)  !important; }
    .badge-success  { background: rgba(34,197,94,.2)   !important; color: var(--success)  !important; }
    .badge-danger   { background: rgba(239,68,68,.2)   !important; color: var(--danger)   !important; }
    .badge-info     { background: rgba(56,189,248,.2)  !important; color: var(--info)     !important; }
    .badge-primary  { background: rgba(79,127,255,.2)  !important; color: var(--accent)   !important; }
    .badge-secondary{ background: rgba(148,163,184,.15)!important; color: var(--text-2)   !important; }

    /* ─── BUTTONS ─── */
    .btn { border-radius: var(--radius-sm); font-weight: 500; font-size: 0.875rem; transition: all var(--transition); border: none; }
    .btn-primary { background: var(--accent-g); color: #fff; }
    .btn-primary:hover { opacity: .85; transform: translateY(-1px); color: #fff; box-shadow: 0 6px 20px rgba(79,127,255,.4); }
    .btn-success { background: linear-gradient(135deg,#16a34a,#22c55e); color: #fff; }
    .btn-success:hover { opacity: .85; color: #fff; transform: translateY(-1px); }
    .btn-warning { background: linear-gradient(135deg,#d97706,#f59e0b); color: #fff; }
    .btn-warning:hover { opacity: .85; color: #fff; transform: translateY(-1px); }
    .btn-danger { background: linear-gradient(135deg,#dc2626,#ef4444); color: #fff; }
    .btn-danger:hover { opacity: .85; color: #fff; transform: translateY(-1px); }
    .btn-info { background: linear-gradient(135deg,#0284c7,#38bdf8); color: #fff; }
    .btn-info:hover { opacity: .85; color: #fff; transform: translateY(-1px); }
    .btn-secondary { background: var(--navy-500); color: var(--text-2); border: 1px solid var(--border); }
    .btn-secondary:hover { background: var(--navy-400); color: var(--text-1); }
    .btn-outline-primary { border: 1px solid var(--accent) !important; color: var(--accent) !important; background: transparent; }
    .btn-outline-primary:hover { background: rgba(79,127,255,.1) !important; }
    .btn-outline-secondary { border: 1px solid var(--border) !important; color: var(--text-2) !important; background: transparent; }
    .btn-outline-secondary:hover { background: var(--glass) !important; color: var(--text-1) !important; }
    .btn-sm { font-size: 0.75rem; padding: 5px 12px; }
    .btn-lg { font-size: 1rem; padding: 12px 24px; }
    .btn-block { display: block; width: 100%; text-align: center; }

    /* ─── FORMS ─── */
    .form-control {
        background: var(--navy-700);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        color: var(--text-1);
        font-size: 0.875rem;
        padding: 10px 14px;
        transition: border-color var(--transition), box-shadow var(--transition);
    }
    .form-control:focus {
        background: var(--navy-700);
        border-color: var(--accent);
        color: var(--text-1);
        box-shadow: 0 0 0 3px rgba(79,127,255,.15);
        outline: none;
    }
    .form-control::placeholder { color: var(--text-3); }
    .form-control option { background: var(--navy-700); color: var(--text-1); }
    select.form-control { appearance: auto; }
    .form-group label { font-size: 0.8rem; font-weight: 600; color: var(--text-2); margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: .04em; }
    .form-text { color: var(--text-3); font-size: 0.75rem; margin-top: 4px; }
    .input-group-text { background: var(--navy-500); border: 1px solid var(--border); color: var(--text-2); }
    textarea.form-control { resize: vertical; min-height: 90px; }

    /* ─── ALERTS ─── */
    .alert { border: none; border-radius: var(--radius-sm); font-size: 0.875rem; padding: 12px 16px; }
    .alert-success  { background: rgba(34,197,94,.12);  color: #4ade80; border-left: 3px solid var(--success); }
    .alert-danger   { background: rgba(239,68,68,.12);  color: #f87171; border-left: 3px solid var(--danger); }
    .alert-warning  { background: rgba(245,158,11,.12); color: #fbbf24; border-left: 3px solid var(--warning); }
    .alert-info     { background: rgba(56,189,248,.12); color: #38bdf8; border-left: 3px solid var(--info); }
    .alert button.close { color: inherit; opacity: .6; }

    /* ─── BREADCRUMB ─── */
    .breadcrumb { background: transparent; padding: 0; margin-bottom: 20px; }
    .breadcrumb-item { font-size: 0.8rem; color: var(--text-3); }
    .breadcrumb-item a { color: var(--accent); text-decoration: none; }
    .breadcrumb-item.active { color: var(--text-2); }
    .breadcrumb-item + .breadcrumb-item::before { color: var(--text-3); }

    /* ─── MODAL ─── */
    .modal-content { background: var(--navy-600); border: 1px solid var(--border); border-radius: var(--radius); color: var(--text-1); }
    .modal-header { border-bottom: 1px solid var(--border); }
    .modal-footer { border-top: 1px solid var(--border); }
    .modal-title { font-size: 1rem; font-weight: 600; }

    /* ─── LIST GROUP ─── */
    .list-group-item { background: var(--navy-600); border: 1px solid var(--border); color: var(--text-1); font-size: 0.875rem; }
    .list-group-item-action:hover { background: var(--glass-2); color: var(--text-1); }
    .list-group-flush .list-group-item { border-left: none; border-right: none; border-radius: 0; }

    /* ─── MISC UTILS ─── */
    .text-gray-800 { color: var(--text-1) !important; }
    .text-gray-300 { color: var(--text-3) !important; }
    .text-muted { color: var(--text-2) !important; }
    .text-success { color: var(--success) !important; }
    .text-danger  { color: var(--danger)  !important; }
    .text-warning { color: var(--warning) !important; }
    .text-info    { color: var(--info)    !important; }
    .text-primary { color: var(--accent)  !important; }
    .border { border-color: var(--border) !important; }
    .border-right { border-right: 1px solid var(--border) !important; }
    .border-bottom { border-bottom: 1px solid var(--border) !important; }
    .bg-primary { background: var(--accent-g) !important; }
    .bg-success { background: linear-gradient(135deg,#16a34a,#22c55e) !important; }
    .bg-warning { background: linear-gradient(135deg,#d97706,#f59e0b) !important; }
    .bg-danger  { background: linear-gradient(135deg,#dc2626,#ef4444) !important; }
    .bg-info    { background: linear-gradient(135deg,#0284c7,#38bdf8) !important; }
    .bg-secondary { background: var(--navy-500) !important; }
    .bg-white   { background: var(--navy-600) !important; }
    .shadow-sm  { box-shadow: 0 2px 12px rgba(0,0,0,.3) !important; }
    .dropdown-menu { background: var(--navy-600); border: 1px solid var(--border); border-radius: var(--radius-sm); }
    .dropdown-item { color: var(--text-1); font-size: 0.875rem; }
    .dropdown-item:hover { background: var(--glass-2); color: var(--text-1); }
    .dropdown-header { color: var(--text-2); font-size: 0.75rem; }
    .dropdown-divider { border-color: var(--border); }
    .page-link { background: var(--navy-600); border-color: var(--border); color: var(--accent); }
    .page-item.active .page-link { background: var(--accent-g); border-color: transparent; }
    hr { border-color: var(--border); }
    code { background: var(--navy-700); color: #a5b4fc; padding: 2px 6px; border-radius: 4px; font-size: .85em; }
    .close { color: var(--text-2) !important; }

    /* ─── BORDER-LEFT UTILS ─── */
    .border-left-primary { border-left: 4px solid var(--accent) !important; }
    .border-left-success { border-left: 4px solid var(--success) !important; }
    .border-left-warning { border-left: 4px solid var(--warning) !important; }
    .border-left-info    { border-left: 4px solid var(--info) !important; }
    .border-left-danger  { border-left: 4px solid var(--danger) !important; }
    .border-left-secondary { border-left: 4px solid var(--text-3) !important; }
    .text-xs { font-size: 0.7rem; }
    .font-weight-bold { font-weight: 700; }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 767px) {
        body { margin-left: 0 !important; }
        .sidebar { transform: translateX(-100%); }
        .sidebar.mobile-open { transform: translateX(0); width: var(--sidebar-open); }
        .topnav { padding: 0 16px; }
    }
    </style>
</head>
<body>
<div id="wrapper" class="d-flex">