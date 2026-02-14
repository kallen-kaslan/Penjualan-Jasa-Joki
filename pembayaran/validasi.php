<?php
/**
 * Pembayaran - Validasi Handler
 * Process validasi pembayaran dari admin (AJAX/Direct)
 * Bisa diakses via AJAX atau form POST
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

// Harus admin
requireAdmin();

// Validasi request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    die(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

// Validasi CSRF
requireCSRF();

// Get parameters
$action = clean($_POST['action'] ?? '');
$pesanan_id = (int)($_POST['pesanan_id'] ?? 0);
$alasan = clean($_POST['alasan'] ?? '');

// Validasi input
if (empty($action) || $pesanan_id <= 0) {
    respondJson(false, 'Parameter tidak valid');
}

if (!in_array($action, ['approve', 'reject'])) {
    respondJson(false, 'Aksi tidak valid');
}

// Cek pesanan exists
$pesanan = fetchOne("
    SELECT p.*, u.username, u.email, pj.nama as penjoki_nama
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.id = ?
", [$pesanan_id]);

if (!$pesanan) {
    respondJson(false, 'Pesanan tidak ditemukan');
}

// Cek apakah ada bukti bayar
if (!$pesanan['bukti_bayar']) {
    respondJson(false, 'Belum ada bukti pembayaran untuk pesanan ini');
}

// Cek apakah sudah divalidasi
if ($pesanan['status_pembayaran'] === 'DEAL') {
    respondJson(false, 'Pembayaran sudah divalidasi sebelumnya');
}

try {
    // Begin transaction
    $pdo = getConnection();
    $pdo->beginTransaction();
    
    if ($action === 'approve') {
        // APPROVE - Update status pembayaran menjadi DEAL
        execute("UPDATE pemesanan SET status_pembayaran = 'DEAL' WHERE id = ?", [$pesanan_id]);
        
        // Buat notifikasi ke user
        $pesan = "Pembayaran pesanan #$pesanan_id untuk game {$pesanan['game']} telah divalidasi. " .
                 "Penjoki {$pesanan['penjoki_nama']} akan segera memproses pesanan Anda.";
        
        createNotification($pesanan['user_id'], $pesan, 'success');
        
        // Log activity (optional)
        logActivity(getUserId(), 'approve_payment', "Approved payment for order #$pesanan_id");
        
        $pdo->commit();
        
        respondJson(true, 'Pembayaran berhasil divalidasi', [
            'pesanan_id' => $pesanan_id,
            'status' => 'DEAL',
            'username' => $pesanan['username']
        ]);
        
    } elseif ($action === 'reject') {
        // REJECT - Hapus bukti bayar dan tetap MENUNGGU
        
        // Validasi alasan
        if (empty($alasan)) {
            $pdo->rollBack();
            respondJson(false, 'Alasan penolakan harus diisi');
        }
        
        // Hapus file bukti bayar
        if ($pesanan['bukti_bayar']) {
            $filePath = __DIR__ . '/../uploads/bukti_bayar/' . $pesanan['bukti_bayar'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        // Update database - hapus bukti bayar
        execute("UPDATE pemesanan SET bukti_bayar = NULL WHERE id = ?", [$pesanan_id]);
        
        // Buat notifikasi ke user
        $pesan = "Pembayaran pesanan #$pesanan_id ditolak. " .
                 "Alasan: $alasan. " .
                 "Silakan upload ulang bukti pembayaran yang valid.";
        
        createNotification($pesanan['user_id'], $pesan, 'danger');
        
        // Log activity (optional)
        logActivity(getUserId(), 'reject_payment', "Rejected payment for order #$pesanan_id. Reason: $alasan");
        
        $pdo->commit();
        
        respondJson(true, 'Pembayaran ditolak. User akan menerima notifikasi.', [
            'pesanan_id' => $pesanan_id,
            'status' => 'MENUNGGU',
            'alasan' => $alasan
        ]);
    }
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Log error
    error_log("Payment validation error: " . $e->getMessage());
    
    respondJson(false, 'Terjadi kesalahan sistem: ' . $e->getMessage());
}

/**
 * Helper function untuk JSON response
 */
function respondJson($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Helper function untuk log activity (optional)
 */
function logActivity($user_id, $action, $description) {
    try {
        // Bisa disimpan ke tabel log_aktivitas jika ada
        // Untuk saat ini hanya error_log
        error_log("User $user_id - $action: $description");
        
        // Uncomment jika ada tabel logs
        /*
        $sql = "INSERT INTO activity_logs (user_id, action, description, created_at) 
                VALUES (?, ?, ?, NOW())";
        insert($sql, [$user_id, $action, $description]);
        */
    } catch (Exception $e) {
        // Silent fail - jangan ganggu proses utama
        error_log("Failed to log activity: " . $e->getMessage());
    }
}
?>