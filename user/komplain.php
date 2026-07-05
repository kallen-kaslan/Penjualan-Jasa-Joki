<?php
/**
 * User - Komplain
 * Buat komplain dari order, lihat list komplain, dan chat per thread
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Komplain Saya';
$userId    = getUserId();

// Handle form buat komplain baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRF();

    if ($_POST['action'] === 'create') {
        $order_id = (int)($_POST['order_id'] ?? 0);
        $subject  = clean($_POST['subject'] ?? '');
        $message  = clean($_POST['message'] ?? '');

        if (!$order_id || empty($subject) || empty($message)) {
            redirect('/sistem-joki/user/komplain.php', 'Semua field harus diisi', 'error');
        }

        // Pastikan order milik user ini
        $order = fetchOne("SELECT id, game FROM pemesanan WHERE id = ? AND user_id = ?", [$order_id, $userId]);
        if (!$order) {
            redirect('/sistem-joki/user/komplain.php', 'Order tidak ditemukan', 'error');
        }

        // Cek tidak ada komplain OPEN/PROCESS untuk order yang sama
        $existing = fetchOne("SELECT id FROM complaints WHERE order_id = ? AND user_id = ? AND status != 'CLOSED'", [$order_id, $userId]);
        if ($existing) {
            redirect('/sistem-joki/user/komplain.php?id=' . $existing['id'], 'Sudah ada komplain aktif untuk order ini', 'warning');
        }

        $newId = insert(
            "INSERT INTO complaints (order_id, user_id, subject, message, status, created_at) VALUES (?, ?, ?, ?, 'OPEN', NOW())",
            [$order_id, $userId, $subject, $message]
        );

        // Insert pesan pertama sebagai reply
        insert(
            "INSERT INTO complaint_replies (complaint_id, sender_type, sender_id, message, created_at) VALUES (?, 'user', ?, ?, NOW())",
            [$newId, $userId, $message]
        );

        // Notifikasi admin
        $admins = fetchAll("SELECT id FROM users WHERE role = 'admin'");
        foreach ($admins as $adm) {
            createNotification($adm['id'], "🚨 Komplain baru #{$newId} dari " . getUsername() . " untuk order #{$order_id} ({$order['game']}): {$subject}", 'warning');
        }

        addLog($userId, 'user', 'complaint_create', "Buat komplain #{$newId} order #{$order_id}: {$subject}");

        redirect('/sistem-joki/user/komplain.php?id=' . $newId, 'Komplain berhasil dibuat!', 'success');
    }
}

// View detail komplain
$detailId = (int)($_GET['id'] ?? 0);
$detail   = null;
if ($detailId) {
    $detail = fetchOne("
        SELECT c.*, pm.game, pm.id as order_id
        FROM complaints c
        JOIN pemesanan pm ON c.order_id = pm.id
        WHERE c.id = ? AND c.user_id = ?
    ", [$detailId, $userId]);
    if (!$detail) {
        redirect('/sistem-joki/user/komplain.php', 'Komplain tidak ditemukan', 'error');
    }
}

// List semua komplain user
$myComplaints = fetchAll("
    SELECT c.*, pm.game
    FROM complaints c
    JOIN pemesanan pm ON c.order_id = pm.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
", [$userId]);

// Ambil order yang bisa dikomplain (status_pengerjaan != MENUNGGU)
$orderForComplain = fetchAll("
    SELECT pm.id, pm.game, pm.status_pengerjaan
    FROM pemesanan pm
    WHERE pm.user_id = ?
      AND pm.status_pengerjaan != 'MENUNGGU'
    ORDER BY pm.created_at DESC
", [$userId]);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>

    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Komplain Saya</li>
            </ol>
        </nav>

        <?php displayFlash(); ?>

        <?php if ($detail): ?>
        <!-- ═══════════ DETAIL / CHAT VIEW ═══════════ -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">
                <i class="fas fa-comments"></i> Komplain #<?= $detail['id'] ?> — <?= clean($detail['subject']) ?>
            </h1>
            <a href="/sistem-joki/user/komplain.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-lg-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"><h6 class="mb-0">Info Komplain</h6></div>
                    <div class="card-body small">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted">Order</td><td><strong>#<?= $detail['order_id'] ?></strong> <?= clean($detail['game']) ?></td></tr>
                            <tr><td class="text-muted">Subject</td><td><?= clean($detail['subject']) ?></td></tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td><span class="badge <?= getStatusBadge($detail['status']) ?>"><?= $detail['status'] ?></span></td>
                            </tr>
                            <tr><td class="text-muted">Dibuat</td><td><?= formatTanggal($detail['created_at']) ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="fas fa-comments"></i> Thread Percakapan</h6>
                        <span id="status-badge" class="badge <?= getStatusBadge($detail['status']) ?>"><?= $detail['status'] ?></span>
                    </div>
                    <div class="card-body" id="chat-box" style="height:380px; overflow-y:auto; background:#f8f9fc; padding:1rem;">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-spinner fa-spin"></i> Memuat percakapan...
                        </div>
                    </div>

                    <?php if ($detail['status'] !== 'CLOSED'): ?>
                    <div class="card-footer bg-white border-top">
                        <form id="form-reply">
                            <?= csrfField() ?>
                            <div class="input-group">
                                <input type="text" id="reply-message" class="form-control"
                                       placeholder="Ketik pesan..." autocomplete="off" required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Kirim
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="card-footer bg-secondary text-white text-center">
                        <i class="fas fa-lock"></i> Komplain ini sudah ditutup
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script>
        const COMPLAINT_ID = <?= $detail['id'] ?>;
        const CSRF_TOKEN   = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const CHAT_URL     = '/sistem-joki/ajax/complaint_chat.php?complaint_id=' + COMPLAINT_ID;
        let lastCount = 0;

        function renderReplies(replies) {
            const box = document.getElementById('chat-box');
            if (!replies.length) {
                box.innerHTML = '<div class="text-center text-muted py-4">Belum ada pesan</div>';
                return;
            }
            if (replies.length === lastCount) return; // tidak ada perubahan
            lastCount = replies.length;

            box.innerHTML = replies.map(r => {
                const isMe   = r.sender_type === 'user';
                const align  = isMe ? 'flex-end' : 'flex-start';
                const bg     = isMe ? '#4e73df' : '#fff';
                const color  = isMe ? '#fff' : '#333';
                const border = isMe ? '' : 'border:1px solid #dee2e6;';
                return `<div style="display:flex; justify-content:${align}; margin-bottom:12px;">
                    <div style="max-width:70%; background:${bg}; color:${color}; padding:10px 14px; border-radius:12px; ${border} box-shadow:0 1px 3px rgba(0,0,0,0.1);">
                        <div style="font-size:0.75rem; opacity:0.75; margin-bottom:4px;">
                            <strong>${r.sender_type === 'admin' ? '🛡️ Admin' : '👤 ' + r.sender_name}</strong> · ${r.time_ago}
                        </div>
                        <div>${r.message}</div>
                    </div>
                </div>`;
            }).join('');
            box.scrollTop = box.scrollHeight;
        }

        function loadChat() {
            fetch(CHAT_URL)
                .then(r => r.json())
                .then(data => {
                    if (data.success) renderReplies(data.replies);
                });
        }

        // Submit reply
        document.getElementById('form-reply')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const msg = document.getElementById('reply-message').value.trim();
            if (!msg) return;

            const fd = new FormData();
            fd.append('complaint_id', COMPLAINT_ID);
            fd.append('message', msg);
            fd.append('csrf_token', CSRF_TOKEN);

            fetch('/sistem-joki/ajax/complaint_chat.php', { method:'POST', body:fd })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('reply-message').value = '';
                        loadChat();
                    } else {
                        alert(data.message);
                    }
                });
        });

        // Load awal & poll tiap 5 detik
        loadChat();
        setInterval(loadChat, 5000);
        </script>

        <?php else: ?>
        <!-- ═══════════ LIST VIEW + FORM ═══════════ -->
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus"></i> Buat Komplain Baru</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($orderForComplain)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Belum ada order aktif yang dapat dikomplain.
                            </div>
                        <?php else: ?>
                        <form method="POST">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="create">

                            <div class="form-group">
                                <label><strong>Pilih Order <span class="text-danger">*</span></strong></label>
                                <select name="order_id" class="form-control" required>
                                    <option value="">-- Pilih Order --</option>
                                    <?php foreach ($orderForComplain as $o): ?>
                                        <option value="<?= $o['id'] ?>">#<?= $o['id'] ?> — <?= clean($o['game']) ?> (<?= $o['status_pengerjaan'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><strong>Subject <span class="text-danger">*</span></strong></label>
                                <input type="text" name="subject" class="form-control"
                                       placeholder="Contoh: Order tidak dikerjakan sesuai kesepakatan"
                                       maxlength="255" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Pesan / Detail Keluhan <span class="text-danger">*</span></strong></label>
                                <textarea name="message" class="form-control" rows="4"
                                          placeholder="Ceritakan masalah Anda secara detail..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-paper-plane"></i> Kirim Komplain
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Riwayat Komplain Saya</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($myComplaints)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada komplain</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($myComplaints as $c): ?>
                                <a href="/sistem-joki/user/komplain.php?id=<?= $c['id'] ?>"
                                   class="list-group-item list-group-item-action py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge <?= getStatusBadge($c['status']) ?> mr-2"><?= $c['status'] ?></span>
                                            <strong>#<?= $c['id'] ?></strong> — <?= clean($c['subject']) ?>
                                            <br><small class="text-muted">Order #<?= $c['order_id'] ?> · <?= clean($c['game']) ?> · <?= timeAgo($c['created_at']) ?></small>
                                        </div>
                                        <i class="fas fa-chevron-right text-muted mt-1"></i>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>
