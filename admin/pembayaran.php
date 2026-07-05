<?php
/**
 * Admin - Validasi Pembayaran
 * Halaman untuk melihat dan validasi pembayaran user
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'Validasi Pembayaran';

// Handle Validasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRF();
    
    $pesanan_id = clean($_POST['pesanan_id']);
    $action = $_POST['action']; // 'approve' atau 'reject'
    
    try {
        if ($action === 'approve') {
            // Update status pembayaran
            execute("UPDATE pemesanan SET status_pembayaran = 'DEAL' WHERE id = ?", [$pesanan_id]);
            
            // Buat notifikasi ke user
            $pesanan = fetchOne("SELECT user_id, game FROM pemesanan WHERE id = ?", [$pesanan_id]);
            createNotification(
                $pesanan['user_id'], 
                "Pembayaran pesanan #$pesanan_id untuk $pesanan[game] telah divalidasi. Penjoki akan segera memproses pesanan Anda.", 
                'success'
            );
            
            // Log
            addLog(getUserId(), 'admin', 'payment_approve', "Validasi pembayaran manual pesanan #{$pesanan_id}");
            
            redirect('/sistem-joki/admin/pembayaran.php', 'Pembayaran berhasil divalidasi', 'success');
        } elseif ($action === 'reject') {
            $alasan = clean($_POST['alasan'] ?? 'Bukti pembayaran tidak valid');
            
            // Update status kembali ke MENUNGGU dan hapus bukti bayar
            execute("UPDATE pemesanan SET bukti_bayar = NULL WHERE id = ?", [$pesanan_id]);
            
            // Buat notifikasi ke user
            $pesanan = fetchOne("SELECT user_id FROM pemesanan WHERE id = ?", [$pesanan_id]);
            createNotification(
                $pesanan['user_id'], 
                "Pembayaran pesanan #$pesanan_id ditolak. Alasan: $alasan. Silakan upload ulang bukti pembayaran yang valid.", 
                'danger'
            );
            
            // Log
            addLog(getUserId(), 'admin', 'payment_reject', "Tolak pembayaran manual pesanan #{$pesanan_id}. Alasan: {$alasan}");
            
            redirect('/sistem-joki/admin/pembayaran.php', 'Pembayaran ditolak', 'warning');
        }
    } catch (Exception $e) {
        redirect('/sistem-joki/admin/pembayaran.php', 'Error: ' . $e->getMessage(), 'error');
    }
}

// Get pesanan yang menunggu validasi (ada bukti bayar tapi belum DEAL)
$pendingPayments = fetchAll("
    SELECT p.*, u.username, u.email, u.no_wa, pj.nama as penjoki_nama
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.bukti_bayar IS NOT NULL 
    AND p.status_pembayaran = 'MENUNGGU'
    ORDER BY p.updated_at DESC
");

// Get riwayat pembayaran yang sudah divalidasi
$validatedPayments = fetchAll("
    SELECT p.*, u.username, pj.nama as penjoki_nama
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.status_pembayaran = 'DEAL'
    ORDER BY p.updated_at DESC
    LIMIT 10
");

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Validasi Pembayaran</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-money-check-alt"></i> Validasi Pembayaran
            </h1>
            <?php if (count($pendingPayments) > 0): ?>
                <span class="badge badge-danger badge-pill" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    <?= count($pendingPayments) ?> Menunggu Validasi
                </span>
            <?php endif; ?>
        </div>
        
        <!-- Pembayaran Menunggu Validasi -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Menunggu Validasi</h5>
            </div>
            <div class="card-body">
                <?php if (empty($pendingPayments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">Tidak ada pembayaran yang menunggu validasi</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Penjoki</th>
                                    <th>Game</th>
                                    <th>Nominal</th>
                                    <th>Bukti Bayar</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingPayments as $pay): ?>
                                    <tr>
                                        <td><strong>#<?= $pay['id'] ?></strong></td>
                                        <td>
                                            <?= clean($pay['username']) ?><br>
                                            <small class="text-muted">
                                                <?= clean($pay['email']) ?><br>
                                                <?= clean($pay['no_wa']) ?>
                                            </small>
                                        </td>
                                        <td><?= clean($pay['penjoki_nama']) ?></td>
                                        <td><?= clean($pay['game']) ?></td>
                                        <td><strong><?= formatRupiah($pay['nominal']) ?></strong></td>
                                        <td>
                                            <a href="/sistem-joki/uploads/bukti_bayar/<?= $pay['bukti_bayar'] ?>" 
                                               target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-image"></i> Lihat Bukti
                                            </a>
                                        </td>
                                        <td><?= formatTanggal($pay['updated_at']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-success" 
                                                    onclick="validasiPembayaran(<?= $pay['id'] ?>, 'approve')">
                                                <i class="fas fa-check"></i> Validasi
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="tolakPembayaran(<?= $pay['id'] ?>)">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Riwayat Pembayaran Tervalidasi -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-check-circle"></i> Riwayat Tervalidasi</h5>
            </div>
            <div class="card-body">
                <?php if (empty($validatedPayments)): ?>
                    <p class="text-center text-muted">Belum ada pembayaran yang tervalidasi</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Penjoki</th>
                                    <th>Game</th>
                                    <th>Nominal</th>
                                    <th>Status Pengerjaan</th>
                                    <th>Tanggal Validasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($validatedPayments as $val): ?>
                                    <tr>
                                        <td>#<?= $val['id'] ?></td>
                                        <td><?= clean($val['username']) ?></td>
                                        <td><?= clean($val['penjoki_nama']) ?></td>
                                        <td><?= clean($val['game']) ?></td>
                                        <td><?= formatRupiah($val['nominal']) ?></td>
                                        <td>
                                            <span class="badge <?= getStatusBadge($val['status_pengerjaan']) ?>">
                                                <?= $val['status_pengerjaan'] ?>
                                            </span>
                                        </td>
                                        <td><?= formatTanggal($val['updated_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tolak Pembayaran -->
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="pesanan_id" id="tolak_pesanan_id">
                <input type="hidden" name="action" value="reject">
                
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Pembayaran</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Alasan Penolakan *</label>
                        <textarea name="alasan" class="form-control" rows="3" 
                                  placeholder="Contoh: Bukti transfer tidak jelas, nominal tidak sesuai" 
                                  required></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        User akan menerima notifikasi dan diminta untuk upload ulang bukti pembayaran yang valid.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Tolak Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form Hidden untuk Approve -->
<form method="POST" id="formApprove" style="display: none;">
    <?= csrfField() ?>
    <input type="hidden" name="pesanan_id" id="approve_pesanan_id">
    <input type="hidden" name="action" value="approve">
</form>

<script>
function validasiPembayaran(pesananId, action) {
    if (confirm('Yakin ingin memvalidasi pembayaran pesanan #' + pesananId + '?\n\nUser akan diberi notifikasi dan pesanan akan diproses.')) {
        document.getElementById('approve_pesanan_id').value = pesananId;
        document.getElementById('formApprove').submit();
    }
}

function tolakPembayaran(pesananId) {
    document.getElementById('tolak_pesanan_id').value = pesananId;
    $('#modalTolak').modal('show');
}
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>