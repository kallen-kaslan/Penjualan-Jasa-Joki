<?php
/**
 * Admin Dashboard
 * Halaman utama admin dengan statistik dan overview
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

// Proteksi halaman admin
requireAdmin();

$pageTitle = 'Dashboard Admin';

// Ambil statistik dari view
$stats = fetchOne("SELECT * FROM v_dashboard_stats");

// Ambil pesanan terbaru
$recentOrders = fetchAll("
    SELECT p.*, u.username, pj.nama as penjoki_nama 
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    ORDER BY p.created_at DESC
    LIMIT 5
");

// Ambil notifikasi terbaru
$notifications = fetchAll("
    SELECT * FROM notifikasi 
    WHERE user_id = ? AND is_read = 0 
    ORDER BY created_at DESC 
    LIMIT 5
", [getUserId()]);

include __DIR__ . '/../views/default/header.php';
?>

<!-- Sidebar -->
<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<!-- Page Content -->
<div id="page-content-wrapper" class="w-100">
    
    <!-- Top Nav -->
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <!-- Main Content -->
    <div class="container-fluid p-4">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
        
        <!-- Flash Message -->
        <?php displayFlash(); ?>
        
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </h1>
        </div>
        
        <!-- Statistik Cards -->
        <div class="row">
            <!-- Total Users -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Users
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['total_users'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Total Penjoki -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Penjoki
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['total_penjoki'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pesanan Proses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pesanan Proses
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['pesanan_proses'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Total Revenue -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Revenue
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= formatRupiah($stats['total_revenue']) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content Row -->
        <div class="row">
            <!-- Pesanan Terbaru -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-shopping-cart"></i> Pesanan Terbaru</span>
                        <a href="/sistem-joki/admin/pemesanan.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Penjoki</th>
                                        <th>Game</th>
                                        <th>Status</th>
                                        <th>Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recentOrders)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada pesanan
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recentOrders as $order): ?>
                                            <tr>
                                                <td>#<?= $order['id'] ?></td>
                                                <td><?= clean($order['username']) ?></td>
                                                <td><?= clean($order['penjoki_nama']) ?></td>
                                                <td><?= clean($order['game']) ?></td>
                                                <td>
                                                    <span class="badge <?= getStatusBadge($order['status_pengerjaan']) ?>">
                                                        <?= $order['status_pengerjaan'] ?>
                                                    </span>
                                                </td>
                                                <td><?= formatRupiah($order['nominal']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="/sistem-joki/admin/pemesanan.php" class="btn btn-primary btn-sm">
                                Lihat Semua Pesanan <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notifikasi -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-bell"></i> Notifikasi
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($notifications)): ?>
                            <p class="text-center text-muted">Tidak ada notifikasi</p>
                        <?php else: ?>
                            <?php foreach ($notifications as $notif): ?>
                                <div class="alert alert-<?= $notif['jenis'] ?> alert-dismissible fade show">
                                    <small class="text-muted"><?= timeAgo($notif['created_at']) ?></small>
                                    <p class="mb-0 mt-1"><?= clean($notif['pesan']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <div class="text-center mt-3">
                            <a href="/sistem-joki/admin/notifikasi.php" class="btn btn-sm btn-outline-primary">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="row mt-4">
            <div class="col-md-3">
                <a href="/sistem-joki/admin/laporan.php" class="btn btn-lg btn-primary btn-block">
                    <i class="fas fa-chart-line"></i><br>
                    Laporan & Statistik
                </a>
            </div>
            <div class="col-md-3">
                <a href="/sistem-joki/admin/pembayaran.php" class="btn btn-lg btn-warning btn-block">
                    <i class="fas fa-money-check-alt"></i><br>
                    Validasi Pembayaran
                </a>
            </div>
            <div class="col-md-3">
                <a href="/sistem-joki/admin/pemesanan.php" class="btn btn-lg btn-info btn-block">
                    <i class="fas fa-shopping-cart"></i><br>
                    Kelola Pesanan
                </a>
            </div>
            <div class="col-md-3">
                <a href="/sistem-joki/admin/penjoki.php" class="btn btn-lg btn-success btn-block">
                    <i class="fas fa-users"></i><br>
                    Kelola Penjoki
                </a>
            </div>
        </div>
        
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>