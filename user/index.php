<?php
/**
 * User Dashboard
 * Halaman utama user setelah login
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

requireUser();

$pageTitle = 'Dashboard User';
$userId = getUserId();

// Statistik User
$stats = [
    'total_pesanan' => fetchOne("SELECT COUNT(*) as count FROM pemesanan WHERE user_id = ?", [$userId])['count'],
    'pesanan_proses' => fetchOne("SELECT COUNT(*) as count FROM pemesanan WHERE user_id = ? AND status_pengerjaan = 'PROSES'", [$userId])['count'],
    'pesanan_selesai' => fetchOne("SELECT COUNT(*) as count FROM pemesanan WHERE user_id = ? AND status_pengerjaan = 'SELESAI'", [$userId])['count'],
    'menunggu_bayar' => fetchOne("SELECT COUNT(*) as count FROM pemesanan WHERE user_id = ? AND status_pembayaran = 'MENUNGGU'", [$userId])['count']
];

// Pesanan Terbaru User
$recentOrders = fetchAll("
    SELECT p.*, pj.nama as penjoki_nama, pj.foto, pj.rating_avg
    FROM pemesanan p
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
    LIMIT 5
", [$userId]);

// Top Penjoki (berdasarkan rating)
$topPenjoki = fetchAll("
    SELECT * FROM penjoki 
    WHERE status_aktif = 1 
    ORDER BY rating_avg DESC 
    LIMIT 6
");

// Notifikasi User
$notifications = fetchAll("
    SELECT * FROM notifikasi 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
", [$userId]);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-home"></i> Dashboard
            </h1>
            <a href="/sistem-joki/user/pesan.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Buat Pesanan Baru
            </a>
        </div>
        
        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Pesanan
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['total_pesanan'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Sedang Proses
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
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Selesai
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['pesanan_selesai'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card danger h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Menunggu Bayar
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $stats['menunggu_bayar'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                        <span><i class="fas fa-list"></i> Pesanan Terbaru</span>
                        <a href="/sistem-joki/user/pesanan.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentOrders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada pesanan</p>
                                <a href="/sistem-joki/user/pesan.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Buat Pesanan Pertama
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Penjoki</th>
                                            <th>Game</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                            <tr>
                                                <td>#<?= $order['id'] ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($order['foto'])): ?>
                                                            <img 
                                                                src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($order['foto']) ?>"
                                                                alt="Foto Penjoki"
                                                                class="rounded-circle mr-2"
                                                                style="width: 30px; height: 30px; object-fit: cover;"
                                                            >
                                                        <?php endif; ?>
                                                        <span><?= clean($order['penjoki_nama']) ?></span>
                                                    </div>
                                                </td>
                                                <td><?= clean($order['game']) ?></td>
                                                <td>
                                                    <span class="badge <?= getStatusBadge($order['status_pengerjaan']) ?>">
                                                        <?= $order['status_pengerjaan'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="/sistem-joki/user/pesanan.php?id=<?= $order['id'] ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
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
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Penjoki -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-star"></i> Penjoki Terbaik
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($topPenjoki as $pj): ?>
                        <div class="col-md-2 mb-3">
                            <div class="card text-center h-100">
                                <div class="card-body">
                                    <?php if (!empty($pj['foto'])): ?>
                                        <img 
                                            src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($pj['foto']) ?>"
                                            alt="Foto Penjoki"
                                            class="rounded-circle mb-2"
                                            style="width: 60px; height: 60px; object-fit: cover;"
                                        >
                                    <?php else: ?>
                                        <div 
                                            class="rounded-circle bg-secondary text-white mx-auto mb-2"
                                            style="width: 60px; height: 60px; line-height: 60px;"
                                        >
                                            <i class="fas fa-user fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                    <h6 class="mb-1"><?= clean($pj['nama']) ?></h6>
                                    <small class="text-warning">
                                        <i class="fas fa-star"></i> <?= number_format($pj['rating_avg'], 1) ?>
                                    </small>
                                    <p class="small text-muted mb-2"><?= formatRupiah($pj['harga_per_jam']) ?>/jam</p>
                                    <a href="/sistem-joki/user/pesan.php?penjoki_id=<?= $pj['id'] ?>" 
                                       class="btn btn-sm btn-primary btn-block">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>