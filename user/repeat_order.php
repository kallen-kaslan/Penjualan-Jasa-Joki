<?php
/**
 * User - Repeat Order Handler
 * Clone pesanan lama dan buat invoice QRIS baru
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$userId = getUserId();

// Harus POST dengan CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/sistem-joki/user/pesanan.php', 'Akses tidak valid', 'error');
}

requireCSRF();

$parent_order_id = (int)($_POST['parent_order_id'] ?? 0);
if (!$parent_order_id) {
    redirect('/sistem-joki/user/pesanan.php', 'Order tidak valid', 'error');
}

// Ambil data order lama (hanya milik user ini)
$old = fetchOne("
    SELECT * FROM pemesanan WHERE id = ? AND user_id = ?
", [$parent_order_id, $userId]);

if (!$old) {
    redirect('/sistem-joki/user/pesanan.php', 'Order tidak ditemukan', 'error');
}

try {
    // Buat order baru — clone dari yang lama, reset status
    $newOrderId = insert("
        INSERT INTO pemesanan
            (user_id, penjoki_id, game, detail_tugas, kontak, nominal,
             status_pembayaran, status_pengerjaan, parent_order_id, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, 'MENUNGGU', 'MENUNGGU', ?, NOW(), NOW())
    ", [
        $userId,
        $old['penjoki_id'],
        $old['game'],
        $old['detail_tugas'],
        $old['kontak'],
        $old['nominal'],
        $parent_order_id,
    ]);

    // Notifikasi admin
    $admins = fetchAll("SELECT id FROM users WHERE role = 'admin'");
    foreach ($admins as $adm) {
        createNotification(
            $adm['id'],
            "🔄 Repeat Order #{$newOrderId} dari " . getUsername() . " (clone dari #{$parent_order_id}) untuk game {$old['game']}.",
            'info'
        );
    }

    // Catat log
    addLog($userId, 'user', 'repeat_order', "Repeat order #{$newOrderId} dari parent #{$parent_order_id} game: {$old['game']}");

    // Jika sudah ada nominal (dari order lama), langsung ke checkout QRIS
    if ($old['nominal'] > 0) {
        redirect(
            '/sistem-joki/user/checkout.php?order_id=' . $newOrderId,
            'Order berhasil diulangi! Silakan lanjutkan pembayaran.',
            'success'
        );
    } else {
        // Belum ada nominal, tunggu penawaran admin
        redirect(
            '/sistem-joki/user/pesanan.php?id=' . $newOrderId,
            'Order berhasil diulangi! Menunggu penawaran harga dari admin.',
            'success'
        );
    }

} catch (Exception $e) {
    redirect('/sistem-joki/user/pesanan.php', 'Gagal mengulang order: ' . $e->getMessage(), 'error');
}
