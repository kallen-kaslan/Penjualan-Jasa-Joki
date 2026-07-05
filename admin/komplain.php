<?php
/**
 * Admin - Kelola Komplain
 * Lihat semua komplain, balas, dan ubah status
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'Kelola Komplain';

// Filter
$filterStatus = clean($_GET['status'] ?? '');
$whereStatus  = $filterStatus ? "AND c.status = '$filterStatus'" : '';

// Detail view
$detailId = (int)($_GET['id'] ?? 0);
$detail   = null;
if ($detailId) {
    $detail = fetchOne("
        SELECT c.*, pm.game, u.username as user_username, u.email as user_email
        FROM complaints c
        JOIN pemesanan pm ON c.order_id = pm.id
        JOIN users u ON c.user_id = u.id
        WHERE c.id = ?
    ", [$detailId]);
}

// List semua komplain
$allComplaints = fetchAll("
    SELECT c.*, pm.game, u.username,
           (SELECT COUNT(*) FROM complaint_replies WHERE complaint_id = c.id) AS reply_count
    FROM complaints c
    JOIN pemesanan pm ON c.order_id = pm.id
    JOIN users u ON c.user_id = u.id
    WHERE 1=1 $whereStatus
    ORDER BY
        CASE c.status WHEN 'OPEN' THEN 1 WHEN 'PROCESS' THEN 2 ELSE 3 END,
        c.created_at DESC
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
                <li class="breadcrumb-item active">Kelola Komplain</li>
            </ol>
        </nav>

        <?php displayFlash(); ?>

        <?php if ($detail): ?>
        <!-- ════════ DETAIL / CHAT VIEW ADMIN ════════ -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0"><i class="fas fa-comments"></i> Komplain #<?= $detail['id'] ?> — <?= clean($detail['subject']) ?></h1>
            <a href="/sistem-joki/admin/komplain.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row">
            <!-- Info Panel -->
            <div class="col-lg-4 mb-3">
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white"><h6 class="mb-0">Info Komplain</h6></div>
                    <div class="card-body small">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td class="text-muted">ID</td><td><strong>#<?= $detail['id'] ?></strong></td></tr>
                            <tr><td class="text-muted">User</td><td><?= clean($detail['user_username']) ?><br><small class="text-muted"><?= clean($detail['user_email']) ?></small></td></tr>
                            <tr><td class="text-muted">Order</td><td>#<?= $detail['order_id'] ?> <?= clean($detail['game']) ?></td></tr>
                            <tr><td class="text-muted">Subject</td><td><?= clean($detail['subject']) ?></td></tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td><span id="info-status-badge" class="badge <?= getStatusBadge($detail['status']) ?>"><?= $detail['status'] ?></span></td>
                            </tr>
                            <tr><td class="text-muted">Dibuat</td><td><?= formatTanggal($detail['created_at']) ?></td></tr>
                        </table>
                    </div>
                </div>

                <!-- Ubah Status -->
                <?php if ($detail['status'] !== 'CLOSED'): ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-warning"><h6 class="mb-0">Ubah Status</h6></div>
                    <div class="card-body">
                        <div class="btn-group-vertical w-100">
                            <button class="btn btn-sm btn-outline-warning mb-1 btn-change-status" data-status="PROCESS">
                                <i class="fas fa-cog"></i> Set PROCESS
                            </button>
                            <button class="btn btn-sm btn-outline-success btn-change-status" data-status="CLOSED">
                                <i class="fas fa-lock"></i> Tutup (CLOSED)
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Chat Box -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0"><i class="fas fa-comments"></i> Thread Chat</h6>
                    </div>
                    <div class="card-body" id="chat-box" style="height:400px; overflow-y:auto; background:#f8f9fc; padding:1rem;">
                        <div class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>
                    </div>

                    <?php if ($detail['status'] !== 'CLOSED'): ?>
                    <div class="card-footer bg-white border-top">
                        <form id="form-reply">
                            <?= csrfField() ?>
                            <div class="input-group">
                                <input type="text" id="reply-message" class="form-control"
                                       placeholder="Balas komplain..." autocomplete="off" required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Balas
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="card-footer bg-secondary text-white text-center">
                        <i class="fas fa-lock"></i> Komplain sudah ditutup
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

        function renderReplies(replies, status) {
            const box = document.getElementById('chat-box');
            if (!replies.length) { box.innerHTML = '<div class="text-center text-muted py-4">Belum ada pesan</div>'; return; }
            if (replies.length === lastCount) return;
            lastCount = replies.length;

            box.innerHTML = replies.map(r => {
                const isAdmin = r.sender_type === 'admin';
                const align   = isAdmin ? 'flex-end' : 'flex-start';
                const bg      = isAdmin ? '#224abe' : '#fff';
                const color   = isAdmin ? '#fff' : '#333';
                const border  = isAdmin ? '' : 'border:1px solid #dee2e6;';
                return `<div style="display:flex;justify-content:${align};margin-bottom:12px;">
                    <div style="max-width:75%;background:${bg};color:${color};padding:10px 14px;border-radius:12px;${border}box-shadow:0 1px 3px rgba(0,0,0,.1);">
                        <div style="font-size:.75rem;opacity:.75;margin-bottom:4px;">
                            <strong>${isAdmin ? '🛡️ Admin' : '👤 ' + r.sender_name}</strong> · ${r.time_ago}
                        </div>
                        <div>${r.message}</div>
                    </div>
                </div>`;
            }).join('');
            box.scrollTop = box.scrollHeight;

            // Update status badge
            const badges = {OPEN:'badge-danger',PROCESS:'badge-warning',CLOSED:'badge-success'};
            const el = document.getElementById('info-status-badge');
            if (el) { el.className = 'badge ' + (badges[status]??'badge-secondary'); el.textContent = status; }
        }

        function loadChat() {
            fetch(CHAT_URL).then(r=>r.json()).then(d=>{ if(d.success) renderReplies(d.replies, d.status); });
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
            fetch('/sistem-joki/ajax/complaint_chat.php', {method:'POST',body:fd})
                .then(r=>r.json()).then(d=>{
                    if(d.success){ document.getElementById('reply-message').value=''; loadChat(); }
                    else alert(d.message);
                });
        });

        // Ubah status
        document.querySelectorAll('.btn-change-status').forEach(btn => {
            btn.addEventListener('click', function() {
                const ns = this.dataset.status;
                if (!confirm(`Ubah status menjadi ${ns}?`)) return;
                const fd = new FormData();
                fd.append('complaint_id', COMPLAINT_ID);
                fd.append('message', `[STATUS DIUBAH KE ${ns}]`);
                fd.append('new_status', ns);
                fd.append('csrf_token', CSRF_TOKEN);
                fetch('/sistem-joki/ajax/complaint_chat.php', {method:'POST',body:fd})
                    .then(r=>r.json()).then(d=>{ if(d.success) location.reload(); else alert(d.message); });
            });
        });

        loadChat();
        setInterval(loadChat, 5000);
        </script>

        <?php else: ?>
        <!-- ════════ LIST VIEW ════════ -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-comments"></i> Kelola Komplain</h1>
            <div>
                <?php
                $statusFilters = ['','OPEN','PROCESS','CLOSED'];
                $statusLabels  = ['Semua','OPEN','PROCESS','CLOSED'];
                foreach ($statusFilters as $i => $s):
                    $active = ($filterStatus === $s) ? 'btn-primary' : 'btn-outline-secondary';
                ?>
                    <a href="?status=<?= $s ?>" class="btn btn-sm <?= $active ?>"><?= $statusLabels[$i] ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <?php if (empty($allComplaints)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-smile fa-3x text-success mb-3"></i>
                        <p class="text-muted">Tidak ada komplain</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Order</th>
                                    <th>Subject</th>
                                    <th>Replies</th>
                                    <th>Status</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allComplaints as $c): ?>
                                <tr>
                                    <td><strong>#<?= $c['id'] ?></strong></td>
                                    <td><?= clean($c['username']) ?></td>
                                    <td>#<?= $c['order_id'] ?> <?= clean($c['game']) ?></td>
                                    <td><?= clean(mb_substr($c['subject'], 0, 50)) ?><?= mb_strlen($c['subject']) > 50 ? '...' : '' ?></td>
                                    <td><span class="badge badge-secondary"><?= $c['reply_count'] ?></span></td>
                                    <td><span class="badge <?= getStatusBadge($c['status']) ?>"><?= $c['status'] ?></span></td>
                                    <td><?= formatTanggal($c['created_at'], 'd M Y') ?></td>
                                    <td>
                                        <a href="/sistem-joki/admin/komplain.php?id=<?= $c['id'] ?>"
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-reply"></i> Balas
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>
