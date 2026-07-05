<?php
/**
 * User - QRIS Checkout Page
 * Halaman pembayaran via QRIS statis dengan invoice unik + countdown timer
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle  = 'Pembayaran QRIS';
$userId     = getUserId();
$order_id   = (int)($_GET['order_id'] ?? 0);

if (!$order_id) {
    redirect('/sistem-joki/user/pesanan.php', 'Pesanan tidak valid', 'error');
}

// Ambil data pesanan
$pesanan = fetchOne("
    SELECT p.*, pj.nama as penjoki_nama
    FROM pemesanan p
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.id = ? AND p.user_id = ?
", [$order_id, $userId]);

if (!$pesanan) {
    redirect('/sistem-joki/user/pesanan.php', 'Pesanan tidak ditemukan', 'error');
}

if ($pesanan['nominal'] <= 0) {
    redirect('/sistem-joki/user/pesanan.php?id=' . $order_id, 'Pesanan belum memiliki nominal. Tunggu penawaran dari admin.', 'warning');
}

// Cek apakah sudah ada payment aktif untuk order ini
$existingPayment = fetchOne("
    SELECT * FROM payments
    WHERE order_id = ? AND payment_status NOT IN ('EXPIRED','REJECTED')
    ORDER BY id DESC LIMIT 1
", [$order_id]);

$payment = $existingPayment;

// Buat payment baru jika belum ada atau sudah expired/rejected
if (!$payment) {
    $invoiceCode = generateInvoiceCode();
    $uniqueCode  = generateUniqueCode();
    $finalAmount = (float)$pesanan['nominal'] + $uniqueCode;
    $expiredAt   = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    $newPaymentId = insert(
        "INSERT INTO payments (order_id, invoice_code, final_amount, unique_code, payment_status, expired_at, created_at)
         VALUES (?, ?, ?, ?, 'PENDING', ?, NOW())",
        [$order_id, $invoiceCode, $finalAmount, $uniqueCode, $expiredAt]
    );

    $payment = fetchOne("SELECT * FROM payments WHERE id = ?", [$newPaymentId]);

    // Log
    addLog($userId, 'user', 'payment_create', "Buat invoice QRIS {$invoiceCode} untuk pesanan #{$order_id}");
}

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>

    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/sistem-joki/user/pesanan.php">Pesanan Saya</a></li>
                <li class="breadcrumb-item active">Pembayaran QRIS</li>
            </ol>
        </nav>

        <?php displayFlash(); ?>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Invoice Header -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body" style="background: linear-gradient(135deg,#4e73df,#224abe); border-radius: 8px; color:#fff;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1"><i class="fas fa-qrcode"></i> Pembayaran QRIS</h4>
                                <p class="mb-0 opacity-75">Invoice: <strong><?= clean($payment['invoice_code']) ?></strong></p>
                            </div>
                            <div class="text-right">
                                <span id="badge-status" class="badge badge-light badge-pill" style="font-size:0.9rem; padding:0.5rem 1rem;">
                                    <?= $payment['payment_status'] ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <!-- QR Code -->
                            <div class="col-md-5 text-center border-right mb-4 mb-md-0">
                                <p class="text-muted small mb-2">Scan QRIS di bawah ini</p>
                                <div id="qr-wrapper">
                                    <?php
                                    $qrisPath = '/sistem-joki/public/assets/qris/qris.png';
                                    $qrisFile = __DIR__ . '/../public/assets/qris/qris.png';
                                    if (file_exists($qrisFile)):
                                    ?>
                                        <img src="<?= $qrisPath ?>" alt="QRIS" class="img-fluid rounded" style="max-width:220px; border:3px solid #4e73df; padding:4px;">
                                    <?php else: ?>
                                        <!-- Placeholder QR jika file belum ada -->
                                        <div style="width:220px; height:220px; margin:auto; background:#f8f9fc; border:3px solid #4e73df; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-qrcode fa-5x mb-2" style="color:#4e73df;"></i>
                                                <p class="small">Upload QRIS ke<br><code>/public/assets/qris/qris.png</code></p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted d-block mt-2">Gunakan aplikasi apapun yang<br>mendukung QRIS / GoPay / OVO / Dana</small>
                            </div>

                            <!-- Detail Pembayaran -->
                            <div class="col-md-7 pl-md-4">
                                <!-- Countdown Timer -->
                                <div id="timer-section" class="alert alert-warning text-center mb-3 py-2" style="border-radius:10px;">
                                    <i class="fas fa-clock"></i>
                                    Selesaikan dalam: <strong><span id="countdown">--:--</span></strong>
                                </div>

                                <!-- Detail -->
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted" width="140">Pesanan</td>
                                        <td><strong>#<?= $pesanan['id'] ?></strong> — <?= clean($pesanan['game']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Penjoki</td>
                                        <td><?= clean($pesanan['penjoki_nama']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Harga Order</td>
                                        <td><?= formatRupiah($pesanan['nominal']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kode Unik</td>
                                        <td>
                                            <span class="badge badge-info">+<?= $payment['unique_code'] ?></span>
                                            <small class="text-muted ml-1">(untuk verifikasi transfer)</small>
                                        </td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="font-weight-bold">Total Bayar</td>
                                        <td>
                                            <h4 class="text-success mb-0 font-weight-bold">
                                                <?= formatRupiah($payment['final_amount']) ?>
                                            </h4>
                                        </td>
                                    </tr>
                                </table>

                                <div class="alert alert-info small py-2">
                                    <i class="fas fa-info-circle"></i>
                                    Transfer <strong>tepat</strong> sebesar <strong><?= formatRupiah($payment['final_amount']) ?></strong>
                                    agar pembayaran dapat diverifikasi otomatis.
                                </div>

                                <!-- Action Buttons -->
                                <div id="action-section">
                                    <?php if ($payment['payment_status'] === 'PENDING'): ?>
                                        <button id="btn-confirm" class="btn btn-success btn-block btn-lg">
                                            <i class="fas fa-check-circle"></i> Saya Sudah Bayar
                                        </button>
                                        <a href="/sistem-joki/user/pesanan.php?id=<?= $order_id ?>"
                                           class="btn btn-outline-secondary btn-block btn-sm mt-2">
                                            Kembali ke Detail Pesanan
                                        </a>
                                    <?php elseif ($payment['payment_status'] === 'PENDING_CONFIRM'): ?>
                                        <div class="alert alert-info text-center">
                                            <i class="fas fa-spinner fa-spin fa-2x d-block mb-2"></i>
                                            <strong>Menunggu Verifikasi Admin</strong><br>
                                            <small>Pembayaran Anda sedang dicek oleh tim kami</small>
                                        </div>
                                    <?php elseif ($payment['payment_status'] === 'PAID'): ?>
                                        <div class="alert alert-success text-center">
                                            <i class="fas fa-check-circle fa-2x d-block mb-2"></i>
                                            <strong>Pembayaran Berhasil!</strong><br>
                                            <small>Order akan segera diproses</small>
                                        </div>
                                        <a href="/sistem-joki/user/pesanan.php?id=<?= $order_id ?>"
                                           class="btn btn-primary btn-block">Lihat Detail Order</a>
                                    <?php elseif ($payment['payment_status'] === 'EXPIRED'): ?>
                                        <div class="alert alert-secondary text-center" id="expired-msg">
                                            <i class="fas fa-times-circle fa-2x d-block mb-2"></i>
                                            <strong>Invoice Expired</strong><br>
                                            <small>Waktu pembayaran telah habis</small>
                                        </div>
                                        <a href="/sistem-joki/user/checkout.php?order_id=<?= $order_id ?>"
                                           class="btn btn-warning btn-block">
                                            <i class="fas fa-redo"></i> Buat Invoice Baru
                                        </a>
                                    <?php elseif ($payment['payment_status'] === 'REJECTED'): ?>
                                        <div class="alert alert-danger text-center">
                                            <i class="fas fa-times-circle fa-2x d-block mb-2"></i>
                                            <strong>Pembayaran Ditolak</strong><br>
                                            <small>Silakan hubungi admin</small>
                                        </div>
                                        <a href="/sistem-joki/user/checkout.php?order_id=<?= $order_id ?>"
                                           class="btn btn-warning btn-block">
                                            <i class="fas fa-redo"></i> Coba Lagi
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// ── CONFIG ──────────────────────────────────────────────
const ORDER_ID    = <?= $order_id ?>;
const EXPIRED_AT  = new Date("<?= str_replace(' ', 'T', $payment['expired_at']) ?>+07:00");
const CSRF_TOKEN  = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const AJAX_STATUS = '/sistem-joki/ajax/payment_status.php?order_id=' + ORDER_ID;
const AJAX_CONFIRM= '/sistem-joki/ajax/confirm_payment.php';

let currentStatus = "<?= $payment['payment_status'] ?>";
let pollInterval  = null;
let timerInterval = null;

// ── COUNTDOWN TIMER ─────────────────────────────────────
function updateCountdown() {
    const now       = new Date();
    const remaining = Math.max(0, Math.floor((EXPIRED_AT - now) / 1000));
    const mins      = String(Math.floor(remaining / 60)).padStart(2, '0');
    const secs      = String(remaining % 60).padStart(2, '0');
    const el        = document.getElementById('countdown');
    const section   = document.getElementById('timer-section');

    if (el) el.textContent = mins + ':' + secs;

    if (remaining === 0 && currentStatus === 'PENDING') {
        section.className = 'alert alert-secondary text-center mb-3 py-2';
        el.textContent = 'EXPIRED';
        clearInterval(timerInterval);
    } else if (remaining < 60) {
        section.className = 'alert alert-danger text-center mb-3 py-2';
    }
}

// ── AJAX POLL STATUS ─────────────────────────────────────
function pollPaymentStatus() {
    fetch(AJAX_STATUS)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            const newStatus = data.payment_status;
            if (newStatus !== currentStatus) {
                currentStatus = newStatus;
                updateBadge(newStatus);
                updateActionSection(newStatus);
            }

            // Stop polling saat sudah final
            if (['PAID','EXPIRED','REJECTED'].includes(newStatus)) {
                clearInterval(pollInterval);
                clearInterval(timerInterval);
            }
        })
        .catch(() => {}); // silent fail
}

function updateBadge(status) {
    const badge = document.getElementById('badge-status');
    if (!badge) return;
    const colors = { PENDING:'secondary', PENDING_CONFIRM:'info', PAID:'success', EXPIRED:'dark', REJECTED:'danger' };
    badge.className = 'badge badge-' + (colors[status] ?? 'secondary') + ' badge-pill';
    badge.textContent = status;
}

function updateActionSection(status) {
    const section = document.getElementById('action-section');
    if (!section) return;

    const msgs = {
        'PENDING_CONFIRM': `<div class="alert alert-info text-center"><i class="fas fa-spinner fa-spin fa-2x d-block mb-2"></i><strong>Menunggu Verifikasi Admin</strong><br><small>Pembayaran sedang dicek oleh tim kami</small></div>`,
        'PAID': `<div class="alert alert-success text-center"><i class="fas fa-check-circle fa-2x d-block mb-2"></i><strong>Pembayaran Berhasil!</strong><br><small>Order akan segera diproses</small></div><a href="/sistem-joki/user/pesanan.php?id=${ORDER_ID}" class="btn btn-primary btn-block">Lihat Detail Order</a>`,
        'EXPIRED': `<div class="alert alert-secondary text-center"><i class="fas fa-times-circle fa-2x d-block mb-2"></i><strong>Invoice Expired</strong><br><small>Waktu pembayaran habis</small></div><a href="/sistem-joki/user/checkout.php?order_id=${ORDER_ID}" class="btn btn-warning btn-block"><i class="fas fa-redo"></i> Buat Invoice Baru</a>`,
        'REJECTED': `<div class="alert alert-danger text-center"><i class="fas fa-times-circle fa-2x d-block mb-2"></i><strong>Pembayaran Ditolak</strong><br><small>Silakan hubungi admin</small></div><a href="/sistem-joki/user/checkout.php?order_id=${ORDER_ID}" class="btn btn-warning btn-block"><i class="fas fa-redo"></i> Coba Lagi</a>`,
    };
    if (msgs[status]) section.innerHTML = msgs[status];
}

// ── TOMBOL KONFIRMASI ────────────────────────────────────
document.getElementById('btn-confirm')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    const fd = new FormData();
    fd.append('order_id', ORDER_ID);
    fd.append('csrf_token', CSRF_TOKEN);

    fetch(AJAX_CONFIRM, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                currentStatus = 'PENDING_CONFIRM';
                updateBadge('PENDING_CONFIRM');
                updateActionSection('PENDING_CONFIRM');
            } else {
                alert(data.message ?? 'Gagal mengkonfirmasi. Coba lagi.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Saya Sudah Bayar';
            }
        })
        .catch(() => {
            alert('Koneksi gagal. Coba lagi.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle"></i> Saya Sudah Bayar';
        });
});

// ── INIT ─────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const finalStatuses = ['PAID', 'EXPIRED', 'REJECTED'];

    if (!finalStatuses.includes(currentStatus)) {
        // Mulai countdown
        updateCountdown();
        timerInterval = setInterval(updateCountdown, 1000);

        // Poll status tiap 5 detik
        pollInterval = setInterval(pollPaymentStatus, 5000);
    }
});
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>
