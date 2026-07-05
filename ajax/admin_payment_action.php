<?php
/**
 * AJAX - Admin Approve/Reject QRIS Payment
 */
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getRole() !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validateCSRFToken($token)) {
    echo json_encode(['success' => false, 'message' => 'CSRF invalid']);
    exit;
}

$payment_id = (int)($_POST['payment_id'] ?? 0);
$action     = clean($_POST['action'] ?? ''); // 'approve' atau 'reject'
$alasan     = clean($_POST['alasan'] ?? '');

if (!$payment_id || !in_array($action, ['approve', 'reject'])) {
    echo json_encode(['success' => false, 'message' => 'Parameter tidak valid']);
    exit;
}

$payment = fetchOne("
    SELECT p.*, pm.user_id, pm.game, pm.nominal
    FROM payments p
    JOIN pemesanan pm ON p.order_id = pm.id
    WHERE p.id = ?
", [$payment_id]);

if (!$payment) {
    echo json_encode(['success' => false, 'message' => 'Payment tidak ditemukan']);
    exit;
}

try {
    if ($action === 'approve') {
        // Update payment status
        execute(
            "UPDATE payments SET payment_status = 'PAID', paid_at = NOW() WHERE id = ?",
            [$payment_id]
        );
        // Update order status pengerjaan ke PROSES
        execute(
            "UPDATE pemesanan SET status_pengerjaan = 'PROSES', status_pembayaran = 'DEAL' WHERE id = ?",
            [$payment['order_id']]
        );
        // Notifikasi user
        createNotification(
            $payment['user_id'],
            "✅ Pembayaran QRIS invoice #{$payment['invoice_code']} untuk pesanan #{$payment['order_id']} ({$payment['game']}) telah DIVERIFIKASI. Order akan segera diproses!",
            'success'
        );
        // Log admin
        addLog(getUserId(), 'admin', 'payment_approve', "Approve QRIS #{$payment['invoice_code']} pesanan #{$payment['order_id']}");

        echo json_encode(['success' => true, 'message' => 'Payment berhasil diapprove. Order dimulai.']);

    } elseif ($action === 'reject') {
        execute(
            "UPDATE payments SET payment_status = 'REJECTED' WHERE id = ?",
            [$payment_id]
        );
        // Notifikasi user
        $msg = "❌ Pembayaran QRIS invoice #{$payment['invoice_code']} untuk pesanan #{$payment['order_id']} DITOLAK.";
        if ($alasan) $msg .= " Alasan: $alasan";
        createNotification($payment['user_id'], $msg, 'danger');

        // Log admin
        addLog(getUserId(), 'admin', 'payment_reject', "Reject QRIS #{$payment['invoice_code']} pesanan #{$payment['order_id']}. Alasan: $alasan");

        echo json_encode(['success' => true, 'message' => 'Payment ditolak.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
