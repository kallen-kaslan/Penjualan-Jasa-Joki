<?php
/**
 * Admin - QRIS Payment Manager
 * Approve / Reject pembayaran QRIS dari user
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'QRIS Payment Manager';

// Get payment pending verifikasi
$pendingQris = fetchAll("
    SELECT p.*, pm.game, pm.user_id, u.username, u.no_wa, pj.nama as penjoki_nama
    FROM payments p
    JOIN pemesanan pm ON p.order_id = pm.id
    JOIN users u ON pm.user_id = u.id
    JOIN penjoki pj ON pm.penjoki_id = pj.id
    WHERE p.payment_status = 'PENDING_CONFIRM'
    ORDER BY p.created_at DESC
");

// Get riwayat QRIS (semua selain PENDING)
$historyQris = fetchAll("
    SELECT p.*, pm.game, u.username, pj.nama as penjoki_nama
    FROM payments p
    JOIN pemesanan pm ON p.order_id = pm.id
    JOIN users u ON pm.user_id = u.id
    JOIN penjoki pj ON pm.penjoki_id = pj.id
    WHERE p.payment_status != 'PENDING'
    ORDER BY p.created_at DESC
    LIMIT 30
");

// Auto-expire: update payment yang sudah lewat batas waktu
execute("
    UPDATE payments
    SET payment_status = 'EXPIRED'
    WHERE payment_status = 'PENDING'
      AND expired_at < NOW()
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
                <li class="breadcrumb-item active">QRIS Payment Manager</li>
            </ol>
        </nav>

        <?php displayFlash(); ?>

        <!-- Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-qrcode"></i> QRIS Payment Manager
            </h1>
            <?php if (count($pendingQris) > 0): ?>
                <span class="badge badge-danger badge-pill" style="font-size:1rem; padding:0.5rem 1rem;">
                    <?= count($pendingQris) ?> Menunggu Verifikasi
                </span>
            <?php endif; ?>
        </div>

        <!-- PENDING CONFIRM -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Menunggu Verifikasi QRIS</h5>
            </div>
            <div class="card-body">
                <?php if (empty($pendingQris)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">Tidak ada pembayaran QRIS yang menunggu verifikasi</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>User</th>
                                    <th>Pesanan</th>
                                    <th>Total Bayar</th>
                                    <th>Kode Unik</th>
                                    <th>Expired At</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingQris as $pay): ?>
                                <tr>
                                    <td>
                                        <strong><?= clean($pay['invoice_code']) ?></strong><br>
                                        <small class="text-muted">#<?= $pay['order_id'] ?></small>
                                    </td>
                                    <td>
                                        <?= clean($pay['username']) ?><br>
                                        <small class="text-muted"><?= clean($pay['no_wa']) ?></small>
                                    </td>
                                    <td>
                                        <?= clean($pay['game']) ?><br>
                                        <small class="text-muted"><?= clean($pay['penjoki_nama']) ?></small>
                                    </td>
                                    <td>
                                        <strong class="text-success"><?= formatRupiah($pay['final_amount']) ?></strong><br>
                                        <small class="text-muted">+<?= $pay['unique_code'] ?> kode unik</small>
                                    </td>
                                    <td><span class="badge badge-info"><?= $pay['unique_code'] ?></span></td>
                                    <td>
                                        <span class="<?= strtotime($pay['expired_at']) < time() ? 'text-danger' : 'text-success' ?>">
                                            <?= formatTanggal($pay['expired_at']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success btn-approve"
                                                data-id="<?= $pay['id'] ?>"
                                                data-invoice="<?= clean($pay['invoice_code']) ?>">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-reject"
                                                data-id="<?= $pay['id'] ?>"
                                                data-invoice="<?= clean($pay['invoice_code']) ?>">
                                            <i class="fas fa-times"></i> Reject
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

        <!-- RIWAYAT QRIS -->
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat QRIS Payment</h5>
            </div>
            <div class="card-body">
                <?php if (empty($historyQris)): ?>
                    <p class="text-muted text-center">Belum ada riwayat</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>User</th>
                                    <th>Game</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Paid At</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historyQris as $h): ?>
                                <tr>
                                    <td><code><?= clean($h['invoice_code']) ?></code></td>
                                    <td><?= clean($h['username']) ?></td>
                                    <td><?= clean($h['game']) ?></td>
                                    <td><?= formatRupiah($h['final_amount']) ?></td>
                                    <td><span class="badge <?= getStatusBadge($h['payment_status']) ?>"><?= $h['payment_status'] ?></span></td>
                                    <td><?= $h['paid_at'] ? formatTanggal($h['paid_at']) : '-' ?></td>
                                    <td><?= formatTanggal($h['created_at']) ?></td>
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

<!-- Modal Reject -->
<div class="modal fade" id="modalReject" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-times"></i> Tolak Pembayaran QRIS</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Invoice: <strong id="reject-invoice-label"></strong></p>
                <div class="form-group">
                    <label>Alasan Penolakan</label>
                    <textarea id="reject-alasan" class="form-control" rows="3"
                              placeholder="Nominal tidak sesuai, transfer tidak terbaca..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-do-reject">
                    <i class="fas fa-times"></i> Tolak Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const AJAX_URL   = '/sistem-joki/ajax/admin_payment_action.php';

let rejectPaymentId = null;

// APPROVE
document.querySelectorAll('.btn-approve').forEach(btn => {
    btn.addEventListener('click', function() {
        const id      = this.dataset.id;
        const invoice = this.dataset.invoice;

        if (!confirm(`Approve pembayaran invoice ${invoice}?\n\nOrder akan otomatis diubah ke status PROSES.`)) return;

        const fd = new FormData();
        fd.append('payment_id', id);
        fd.append('action', 'approve');
        fd.append('csrf_token', CSRF_TOKEN);

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(AJAX_URL, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload();
                else { this.disabled = false; this.innerHTML = '<i class="fas fa-check"></i> Approve'; }
            });
    });
});

// REJECT — buka modal
document.querySelectorAll('.btn-reject').forEach(btn => {
    btn.addEventListener('click', function() {
        rejectPaymentId = this.dataset.id;
        document.getElementById('reject-invoice-label').textContent = this.dataset.invoice;
        document.getElementById('reject-alasan').value = '';
        $('#modalReject').modal('show');
    });
});

// REJECT — submit
document.getElementById('btn-do-reject')?.addEventListener('click', function() {
    if (!rejectPaymentId) return;
    const alasan = document.getElementById('reject-alasan').value.trim();

    const fd = new FormData();
    fd.append('payment_id', rejectPaymentId);
    fd.append('action', 'reject');
    fd.append('alasan', alasan);
    fd.append('csrf_token', CSRF_TOKEN);

    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    fetch(AJAX_URL, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            $('#modalReject').modal('hide');
            if (data.success) location.reload();
            else { this.disabled = false; this.innerHTML = '<i class="fas fa-times"></i> Tolak Pembayaran'; }
        });
});
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>
