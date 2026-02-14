<?php
/**
 * User - Notifikasi
 * Riwayat notifikasi user dengan fitur hapus & tandai baca
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Notifikasi';
$userId = getUserId();

// Mark as read
if (isset($_GET['mark_read']) && $_GET['mark_read']) {
    $notif_id = clean($_GET['mark_read']);
    execute("UPDATE notifikasi SET is_read = 1 WHERE id = ? AND user_id = ?", [$notif_id, $userId]);
    redirect('/sistem-joki/user/notifikasi.php', 'Notifikasi ditandai sebagai dibaca', 'success');
}

// Mark all as read
if (isset($_GET['mark_all_read'])) {
    execute("UPDATE notifikasi SET is_read = 1 WHERE user_id = ?", [$userId]);
    redirect('/sistem-joki/user/notifikasi.php', 'Semua notifikasi ditandai sebagai dibaca', 'success');
}

// Delete
if (isset($_GET['delete']) && $_GET['delete']) {
    $notif_id = clean($_GET['delete']);
    execute("DELETE FROM notifikasi WHERE id = ? AND user_id = ?", [$notif_id, $userId]);
    redirect('/sistem-joki/user/notifikasi.php', 'Notifikasi dihapus', 'success');
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

$whereClause = "user_id = ?";
$params = [$userId];

if ($filter === 'unread') {
    $whereClause .= " AND is_read = 0";
} elseif ($filter === 'read') {
    $whereClause .= " AND is_read = 1";
}

$notifications = fetchAll("
    SELECT * FROM notifikasi 
    WHERE $whereClause 
    ORDER BY created_at DESC
", $params);

$unreadCount = fetchOne("SELECT COUNT(*) as c FROM notifikasi WHERE user_id = ? AND is_read = 0", [$userId])['c'];

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Notifikasi</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-bell"></i> Notifikasi
                <?php if ($unreadCount > 0): ?>
                    <span class="badge badge-danger"><?= $unreadCount ?></span>
                <?php endif; ?>
            </h1>
            <?php if ($unreadCount > 0): ?>
                <a href="?mark_all_read=1" class="btn btn-primary">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Filter -->
        <div class="btn-group mb-3" role="group">
            <a href="?filter=all" class="btn btn-outline-primary <?= $filter === 'all' ? 'active' : '' ?>">
                Semua
            </a>
            <a href="?filter=unread" class="btn btn-outline-primary <?= $filter === 'unread' ? 'active' : '' ?>">
                Belum Dibaca (<?= $unreadCount ?>)
            </a>
            <a href="?filter=read" class="btn btn-outline-primary <?= $filter === 'read' ? 'active' : '' ?>">
                Sudah Dibaca
            </a>
        </div>
        
        <!-- Notifikasi List -->
        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($notifications)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada notifikasi</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($notifications as $notif): ?>
                            <?php
                            // Parse pesan untuk detect penawaran (format: pesan|pesanan_id)
                            $pesanParts = explode('|', $notif['pesan']);
                            $pesanText = $pesanParts[0];
                            $pesananId = $pesanParts[1] ?? null;
                            $isOffer = strpos($pesanText, 'PENAWARAN') !== false;
                            ?>
                            <div class="list-group-item <?= $notif['is_read'] ? '' : 'bg-light border-left border-primary' ?>">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <?php if (!$notif['is_read']): ?>
                                            <span class="badge badge-primary mr-2">Baru</span>
                                        <?php endif; ?>
                                        <span class="badge badge-<?= $notif['jenis'] ?> mr-2">
                                            <?= strtoupper($notif['jenis']) ?>
                                        </span>
                                        <p class="mb-2" style="white-space: pre-line;"><?= clean($pesanText) ?></p>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> <?= timeAgo($notif['created_at']) ?>
                                        </small>
                                        
                                        <!-- Action Buttons untuk Penawaran -->
                                        <?php if ($isOffer && $pesananId): ?>
                                            <div class="mt-2">
                                                <a href="/sistem-joki/user/pesanan.php?id=<?= $pesananId ?>" class="btn btn-sm btn-success">
                                                    <i class="fas fa-eye"></i> Lihat Detail & Bayar
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="btn-group ml-3">
                                        <?php if (!$notif['is_read']): ?>
                                            <a href="?mark_read=<?= $notif['id'] ?>" 
                                               class="btn btn-sm btn-outline-success" 
                                               title="Tandai dibaca">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $notif['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Hapus notifikasi ini?')"
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>