<?php
/**
 * AJAX - Complaint Chat (get replies & post reply)
 */
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$complaint_id = (int)($_REQUEST['complaint_id'] ?? 0);
if (!$complaint_id) {
    echo json_encode(['success' => false, 'message' => 'complaint_id diperlukan']);
    exit;
}

// Verifikasi akses ke komplain ini
$complaint = fetchOne("SELECT * FROM complaints WHERE id = ?", [$complaint_id]);
if (!$complaint) {
    echo json_encode(['success' => false, 'message' => 'Komplain tidak ditemukan']);
    exit;
}

// User hanya bisa akses komplain miliknya
if (getRole() === 'user' && $complaint['user_id'] != getUserId()) {
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

// GET — ambil semua reply
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $replies = fetchAll("
        SELECT r.*, u.username
        FROM complaint_replies r
        JOIN users u ON r.sender_id = u.id
        WHERE r.complaint_id = ?
        ORDER BY r.created_at ASC
    ", [$complaint_id]);

    $formatted = array_map(function($r) {
        return [
            'id'          => $r['id'],
            'sender_type' => $r['sender_type'],
            'sender_name' => $r['username'],
            'message'     => $r['message'],
            'created_at'  => $r['created_at'],
            'time_ago'    => timeAgo($r['created_at']),
        ];
    }, $replies);

    echo json_encode([
        'success'  => true,
        'replies'  => $formatted,
        'status'   => $complaint['status'],
    ]);
    exit;
}

// POST — kirim reply baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!validateCSRFToken($token)) {
        echo json_encode(['success' => false, 'message' => 'CSRF invalid']);
        exit;
    }

    if ($complaint['status'] === 'CLOSED') {
        echo json_encode(['success' => false, 'message' => 'Komplain sudah ditutup']);
        exit;
    }

    $message     = trim($_POST['message'] ?? '');
    $new_status  = clean($_POST['new_status'] ?? '');

    if (empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Pesan tidak boleh kosong']);
        exit;
    }

    $sender_type = getRole(); // 'user' atau 'admin'
    $sender_id   = getUserId();

    // Insert reply
    insert(
        "INSERT INTO complaint_replies (complaint_id, sender_type, sender_id, message, created_at) VALUES (?, ?, ?, ?, NOW())",
        [$complaint_id, $sender_type, $sender_id, $message]
    );

    // Update status komplain jika admin mengubahnya
    if (getRole() === 'admin' && $new_status && in_array($new_status, ['OPEN', 'PROCESS', 'CLOSED'])) {
        execute("UPDATE complaints SET status = ? WHERE id = ?", [$new_status, $complaint_id]);
        $complaint['status'] = $new_status;
    } elseif ($complaint['status'] === 'OPEN') {
        // Auto-update ke PROCESS saat ada balasan dari admin
        if (getRole() === 'admin') {
            execute("UPDATE complaints SET status = 'PROCESS' WHERE id = ?", [$complaint_id]);
        }
    }

    // Notifikasi ke pihak lain
    if (getRole() === 'user') {
        // Notifikasi admin
        $admins = fetchAll("SELECT id FROM users WHERE role = 'admin'");
        foreach ($admins as $adm) {
            createNotification($adm['id'], "💬 User " . getUsername() . " membalas komplain #{$complaint_id}: " . substr($message, 0, 80), 'info');
        }
    } else {
        // Notifikasi user pemilik komplain
        createNotification($complaint['user_id'], "💬 Admin membalas komplain #{$complaint_id} Anda: " . substr($message, 0, 80), 'info');
    }

    // Log
    addLog(getUserId(), getRole(), 'complaint_reply', "Balas komplain #{$complaint_id}");

    echo json_encode(['success' => true, 'message' => 'Pesan terkirim', 'status' => $complaint['status']]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
