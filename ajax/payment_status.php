<?php
/**
 * AJAX - Cek Status Payment QRIS
 * Return JSON status payment berdasarkan order_id atau invoice_code
 */
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);
if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'order_id diperlukan']);
    exit;
}

// Ambil payment record
$payment = fetchOne("
    SELECT p.*, pm.game, pm.user_id
    FROM payments p
    JOIN pemesanan pm ON p.order_id = pm.id
    WHERE p.order_id = ?
    ORDER BY p.id DESC
    LIMIT 1
", [$order_id]);

if (!$payment) {
    echo json_encode(['success' => false, 'message' => 'Payment tidak ditemukan']);
    exit;
}

// Validasi ownership (user hanya bisa cek miliknya sendiri)
if (getRole() === 'user' && $payment['user_id'] != getUserId()) {
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

// Cek expired — update otomatis jika sudah expired tapi masih PENDING
$now = time();
$expiredAt = strtotime($payment['expired_at']);
$remaining = $expiredAt - $now;

if ($remaining <= 0 && $payment['payment_status'] === 'PENDING') {
    execute(
        "UPDATE payments SET payment_status = 'EXPIRED' WHERE id = ?",
        [$payment['id']]
    );
    $payment['payment_status'] = 'EXPIRED';
}

echo json_encode([
    'success'        => true,
    'payment_status' => $payment['payment_status'],
    'invoice_code'   => $payment['invoice_code'],
    'final_amount'   => (float)$payment['final_amount'],
    'unique_code'    => (int)$payment['unique_code'],
    'expired_at'     => $payment['expired_at'],
    'remaining_secs' => max(0, $remaining),
    'paid_at'        => $payment['paid_at'],
]);
