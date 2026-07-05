<?php
/**
 * Admin - Activity Log
 * Lihat semua log aktivitas dengan filter
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'Activity Log';

// Filter params
$filterRole   = clean($_GET['role'] ?? '');
$filterAction = clean($_GET['action'] ?? '');
$filterUser   = clean($_GET['user'] ?? '');
$filterDate   = clean($_GET['date'] ?? '');

$where  = [];
$params = [];

if ($filterRole) {
    $where[]  = 'al.role = ?';
    $params[] = $filterRole;
}
if ($filterAction) {
    $where[]  = 'al.action = ?';
    $params[] = $filterAction;
}
if ($filterUser) {
    $where[]  = 'u.username LIKE ?';
    $params[] = '%' . $filterUser . '%';
}
if ($filterDate) {
    $where[]  = 'DATE(al.created_at) = ?';
    $params[] = $filterDate;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$logs = fetchAll("
    SELECT al.*, u.username
    FROM activity_logs al
    LEFT JOIN users u ON al.user_id = u.id
    $whereSQL
    ORDER BY al.created_at DESC
    LIMIT 200
", $params);

// Distinct actions for filter dropdown
$actions = fetchAll("SELECT DISTINCT action FROM activity_logs ORDER BY action");
$roles   = fetchAll("SELECT DISTINCT role FROM activity_logs ORDER BY role");

// Stats
$stats = fetchOne("
    SELECT
        COUNT(*) as total,
        SUM(role = 'admin') as admin_count,
        SUM(role = 'user') as user_count,
        SUM(action = 'login') as login_count,
        SUM(action = 'register') as register_count,
        SUM(action = 'create_order') as order_count
    FROM activity_logs
    WHERE DATE(created_at) = CURDATE()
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
                <li class="breadcrumb-item active">Activity Log</li>
            </ol>
        </nav>

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-history"></i> Activity Log
            </h1>
            <small class="text-muted">Menampilkan 200 log terbaru</small>
        </div>

        <!-- Stats Hari Ini -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-primary shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-info shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Admin Actions</div>
                        <div class="h5 mb-0 font-weight-bold"><?= $stats['admin_count'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-success shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">User Actions</div>
                        <div class="h5 mb-0 font-weight-bold"><?= $stats['user_count'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-warning shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Login</div>
                        <div class="h5 mb-0 font-weight-bold"><?= $stats['login_count'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-secondary shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Register</div>
                        <div class="h5 mb-0 font-weight-bold"><?= $stats['register_count'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-danger shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Orders</div>
                        <div class="h5 mb-0 font-weight-bold"><?= $stats['order_count'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="form-inline flex-wrap gap-2">
                    <div class="form-group mr-2 mb-2">
                        <label class="mr-2">Role:</label>
                        <select name="role" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= clean($r['role']) ?>" <?= $filterRole === $r['role'] ? 'selected' : '' ?>>
                                    <?= clean($r['role']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <label class="mr-2">Action:</label>
                        <select name="action" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <?php foreach ($actions as $a): ?>
                                <option value="<?= clean($a['action']) ?>" <?= $filterAction === $a['action'] ? 'selected' : '' ?>>
                                    <?= clean($a['action']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <label class="mr-2">User:</label>
                        <input type="text" name="user" class="form-control form-control-sm"
                               placeholder="Username..." value="<?= $filterUser ?>">
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <label class="mr-2">Tanggal:</label>
                        <input type="date" name="date" class="form-control form-control-sm"
                               value="<?= $filterDate ?>">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mb-2">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="/sistem-joki/admin/activity_log.php" class="btn btn-secondary btn-sm mb-2">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </form>
            </div>
        </div>

        <!-- Log Table -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <?php if (empty($logs)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada log ditemukan</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                    <th>Deskripsi</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $actionIcons = [
                                    'login'           => ['fa-sign-in-alt', 'text-success'],
                                    'register'        => ['fa-user-plus', 'text-primary'],
                                    'create_order'    => ['fa-shopping-cart', 'text-info'],
                                    'repeat_order'    => ['fa-redo', 'text-warning'],
                                    'payment_create'  => ['fa-qrcode', 'text-secondary'],
                                    'payment_confirm' => ['fa-check-circle', 'text-warning'],
                                    'payment_approve' => ['fa-check-double', 'text-success'],
                                    'payment_reject'  => ['fa-times-circle', 'text-danger'],
                                    'complaint_create'=> ['fa-exclamation-circle', 'text-danger'],
                                    'complaint_reply' => ['fa-comments', 'text-info'],
                                ];
                                foreach ($logs as $log):
                                    $icon  = $actionIcons[$log['action']] ?? ['fa-circle', 'text-muted'];
                                ?>
                                <tr>
                                    <td class="text-nowrap">
                                        <small><?= formatTanggal($log['created_at']) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($log['username']): ?>
                                            <strong><?= clean($log['username']) ?></strong>
                                        <?php else: ?>
                                            <span class="text-muted">Guest</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $log['role'] === 'admin' ? 'badge-primary' : 'badge-secondary' ?>">
                                            <?= clean($log['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas <?= $icon[0] ?> <?= $icon[1] ?>"></i>
                                        <code class="ml-1"><?= clean($log['action']) ?></code>
                                    </td>
                                    <td>
                                        <small><?= clean($log['description'] ?? '-') ?></small>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?= clean($log['ip_address'] ?? '-') ?></small>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 text-muted small text-right">
                        Menampilkan <?= count($logs) ?> entri
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>
