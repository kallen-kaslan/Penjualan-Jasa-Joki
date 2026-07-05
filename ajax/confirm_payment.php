<?php
/**
 * AJAX - User Konfirmasi "Saya Sudah Bayar"
 * Mengubah payment_status ke PENDING_CONFIRM
 */
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getRole() !== 'user') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Validasi CSRF untuk POST AJAX
$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validateCSRFToken($token)) {
    echo json_encode(['success' => false, 'message' => 'CSRF invalid']);
    exit;
}

$order_id = (int)($_POST['order_id'] ?? 0);
if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'order_id diperlukan']);
    exit;
}

// Pastikan payment milik user ini dan masih PENDING
$payment = fetchOne("
    SELECT p.*, pm.user_id, pm.game
    FROM payments p
    JOIN pemesanan pm ON p.order_id = pm.id
    WHERE p.order_id = ? AND pm.user_id = ? AND p.payment_status = 'PENDING'
    ORDER BY p.id DESC LIMIT 1
", [$order_id, getUserId()]);

if (!$payment) {
    echo json_encode(['success' => false, 'message' => 'Payment tidak ditemukan atau sudah diproses']);
    exit;
}

// Cek expired
if (strtotime($payment['expired_at']) <= time()) {
    execute("UPDATE payments SET payment_status = 'EXPIRED' WHERE id = ?", [$payment['id']]);
    echo json_encode(['success' => false, 'message' => 'Invoice sudah expired']);
    exit;
}

// Update ke PENDING_CONFIRM
execute(
    "UPDATE payments SET payment_status = 'PENDING_CONFIRM' WHERE id = ?",
    [$payment['id']]
);

// Notifikasi admin
$adminUsers = fetchAll("SELECT id FROM users WHERE role = 'admin'");
foreach ($adminUsers as $admin) {
    createNotification(
        $admin['id'],
        "💰 User " . getUsername() . " telah konfirmasi pembayaran QRIS #{$payment['invoice_code']} untuk pesanan #{$order_id} ({$payment['game']}). Mohon verifikasi.",
        'info'
    );
}

// Log
addLog(getUserId(), 'user', 'payment_confirm', "Konfirmasi bayar invoice {$payment['invoice_code']} pesanan #{$order_id}");

echo json_encode(['success' => true, 'message' => 'Konfirmasi berhasil. Menunggu verifikasi admin.']);
