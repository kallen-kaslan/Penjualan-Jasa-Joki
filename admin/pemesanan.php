<?php
/**
 * Admin - Kelola Pemesanan
 * Update status pesanan & upload hasil joki
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'Kelola Pemesanan';

// Handle Update Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRF();
    
    $pesanan_id = clean($_POST['pesanan_id']);
    $action = $_POST['action'];
    
    try {
        if ($action === 'update_status') {
            $status_pengerjaan = clean($_POST['status_pengerjaan']);
            
            // Validasi: Tidak bisa set SELESAI tanpa upload hasil
            if ($status_pengerjaan === 'SELESAI') {
                $pesananCheck = fetchOne("SELECT bukti_hasil FROM pemesanan WHERE id = ?", [$pesanan_id]);
                if (!$pesananCheck['bukti_hasil']) {
                    redirect('/sistem-joki/admin/pemesanan.php', 'Tidak dapat mengubah status menjadi SELESAI. Harap upload bukti hasil terlebih dahulu!', 'error');
                }
            }
            
            execute("UPDATE pemesanan SET status_pengerjaan = ? WHERE id = ?", 
                [$status_pengerjaan, $pesanan_id]);
            
            // Notifikasi ke user
            $pesanan = fetchOne("SELECT user_id, game FROM pemesanan WHERE id = ?", [$pesanan_id]);
            $pesan = "Status pesanan #$pesanan_id ($pesanan[game]) diubah menjadi: $status_pengerjaan";
            createNotification($pesanan['user_id'], $pesan, 'info');
            
            redirect('/sistem-joki/admin/pemesanan.php', 'Status pesanan berhasil diupdate', 'success');
        }
        
        if ($action === 'upload_hasil') {
            // Validasi: File harus diupload
            if (!isset($_FILES['bukti_hasil']) || $_FILES['bukti_hasil']['error'] === UPLOAD_ERR_NO_FILE) {
                redirect('/sistem-joki/admin/pemesanan.php', 'Silakan pilih file hasil joki terlebih dahulu', 'error');
            }
            
            // Validasi: Cek apakah pesanan sudah dibayar (DEAL)
            $pesananCheck = fetchOne("SELECT status_pembayaran FROM pemesanan WHERE id = ?", [$pesanan_id]);
            if ($pesananCheck['status_pembayaran'] !== 'DEAL') {
                redirect('/sistem-joki/admin/pemesanan.php', 'Pembayaran harus tervalidasi (DEAL) sebelum upload hasil', 'error');
            }
            
            $uploadResult = uploadFile(
                $_FILES['bukti_hasil'], 
                __DIR__ . '/../uploads/hasil_joki', 
                ['jpg', 'jpeg', 'png', 'pdf', 'zip', 'rar']
            );
            
            if ($uploadResult['success']) {
                // Update bukti hasil dan status menjadi SELESAI
                execute("UPDATE pemesanan SET bukti_hasil = ?, status_pengerjaan = 'SELESAI' WHERE id = ?", 
                    [$uploadResult['filename'], $pesanan_id]);
                
                // Notifikasi ke user
                $pesanan = fetchOne("SELECT user_id, game FROM pemesanan WHERE id = ?", [$pesanan_id]);
                $pesan = "Pesanan #$pesanan_id ($pesanan[game]) telah selesai! Silakan download hasilnya.";
                createNotification($pesanan['user_id'], $pesan, 'success');
                
                redirect('/sistem-joki/admin/pemesanan.php', 'Hasil joki berhasil diupload dan status pesanan menjadi SELESAI', 'success');
            } else {
                redirect('/sistem-joki/admin/pemesanan.php', $uploadResult['message'], 'error');
            }
        }
        
        if ($action === 'delete') {
            execute("UPDATE pemesanan SET status_pengerjaan = 'BATAL', status_pembayaran = 'BATAL' WHERE id = ?", 
                [$pesanan_id]);
            
            redirect('/sistem-joki/admin/pemesanan.php', 'Pesanan berhasil dibatalkan', 'success');
        }
    } catch (Exception $e) {
        redirect('/sistem-joki/admin/pemesanan.php', 'Error: ' . $e->getMessage(), 'error');
    }
}

// Filter
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$whereClause = "1=1";
$params = [];

if ($filter !== 'all') {
    $whereClause .= " AND p.status_pengerjaan = ?";
    $params[] = strtoupper($filter);
}

if (!empty($search)) {
    $whereClause .= " AND (u.username LIKE ? OR p.game LIKE ? OR pj.nama LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Get all pemesanan
$sql = "SELECT p.*, u.username, u.email, pj.nama as penjoki_nama
        FROM pemesanan p
        JOIN users u ON p.user_id = u.id
        JOIN penjoki pj ON p.penjoki_id = pj.id
        WHERE $whereClause
        ORDER BY p.created_at DESC";

$allPesanan = fetchAll($sql, $params);

// Statistik
$stats = [
    'menunggu' => fetchOne("SELECT COUNT(*) as c FROM pemesanan WHERE status_pengerjaan = 'MENUNGGU'")['c'],
    'proses' => fetchOne("SELECT COUNT(*) as c FROM pemesanan WHERE status_pengerjaan = 'PROSES'")['c'],
    'selesai' => fetchOne("SELECT COUNT(*) as c FROM pemesanan WHERE status_pengerjaan = 'SELESAI'")['c'],
    'batal' => fetchOne("SELECT COUNT(*) as c FROM pemesanan WHERE status_pengerjaan = 'BATAL'")['c'],
];

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Kelola Pemesanan</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <h1 class="h3 mb-4 text-gray-800">
            <i class="fas fa-shopping-cart"></i> Kelola Pemesanan
        </h1>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card warning">
                    <div class="card-body">
                        <h6>Menunggu</h6>
                        <h3><?= $stats['menunggu'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card primary">
                    <div class="card-body">
                        <h6>Proses</h6>
                        <h3><?= $stats['proses'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card success">
                    <div class="card-body">
                        <h6>Selesai</h6>
                        <h3><?= $stats['selesai'] ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card danger">
                    <div class="card-body">
                        <h6>Batal</h6>
                        <h3><?= $stats['batal'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter & Search -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="form-inline">
                    <div class="form-group mr-3">
                        <label class="mr-2">Filter Status:</label>
                        <select name="filter" class="form-control" onchange="this.form.submit()">
                            <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Semua</option>
                            <option value="menunggu" <?= $filter === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="proses" <?= $filter === 'proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="selesai" <?= $filter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="batal" <?= $filter === 'batal' ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>
                    <div class="form-group mr-3">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari user, game, penjoki..." 
                               value="<?= clean($search) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if ($filter !== 'all' || !empty($search)): ?>
                        <a href="/sistem-joki/admin/pemesanan.php" class="btn btn-secondary ml-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- Table Pesanan -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Penjoki</th>
                                <th>Game</th>
                                <th>Nominal</th>
                                <th>Status Bayar</th>
                                <th>Status Kerja</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allPesanan)): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada data</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allPesanan as $p): ?>
                                    <tr>
                                        <td><strong>#<?= $p['id'] ?></strong></td>
                                        <td>
                                            <?= clean($p['username']) ?><br>
                                            <small class="text-muted"><?= clean($p['email']) ?></small>
                                        </td>
                                        <td><?= clean($p['penjoki_nama']) ?></td>
                                        <td><?= clean($p['game']) ?></td>
                                        <td><?= formatRupiah($p['nominal']) ?></td>
                                        <td>
                                            <span class="badge <?= getStatusBadge($p['status_pembayaran']) ?>">
                                                <?= $p['status_pembayaran'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?= getStatusBadge($p['status_pengerjaan']) ?>">
                                                <?= $p['status_pengerjaan'] ?>
                                            </span>
                                        </td>
                                        <td><?= formatTanggal($p['created_at'], 'd M Y') ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" 
                                                    onclick="viewDetail(<?= htmlspecialchars(json_encode($p)) ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <?php if ($p['nominal'] == 0): ?>
                                                <!-- Belum ada penawaran -->
                                                <a href="/sistem-joki/admin/kirim-penawaran.php?id=<?= $p['id'] ?>" 
                                                   class="btn btn-sm btn-success" title="Kirim Penawaran">
                                                    <i class="fas fa-paper-plane"></i>
                                                </a>
                                            <?php elseif ($p['status_pembayaran'] === 'DEAL' && $p['status_pengerjaan'] !== 'SELESAI'): ?>
                                                <!-- Sudah DEAL, bisa update status & upload hasil -->
                                                <button class="btn btn-sm btn-primary" 
                                                        onclick="updateStatus(<?= $p['id'] ?>)" title="Update Status">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-warning" 
                                                        onclick="uploadHasil(<?= $p['id'] ?>)" title="Upload Hasil">
                                                    <i class="fas fa-upload"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Detail Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="detailContent"></div>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
<div class="modal fade" id="modalStatus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="pesanan_id" id="status_pesanan_id">
                <input type="hidden" name="action" value="update_status">
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Update Status Pengerjaan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Status Pengerjaan</label>
                        <select name="status_pengerjaan" class="form-control" required>
                            <option value="MENUNGGU">Menunggu</option>
                            <option value="PROSES">Proses</option>
                            <option value="SELESAI">Selesai</option>
                            <option value="BATAL">Batal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload Hasil -->
<div class="modal fade" id="modalHasil" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                <input type="hidden" name="pesanan_id" id="hasil_pesanan_id">
                <input type="hidden" name="action" value="upload_hasil">
                
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Upload Hasil Joki</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>File Hasil</label>
                        <input type="file" name="bukti_hasil" class="form-control-file" 
                               accept="image/*,.pdf,.zip,.rar" required>
                        <small class="text-muted">Format: JPG, PNG, PDF, ZIP, RAR | Max: 5MB</small>
                    </div>
                    <div class="alert alert-info">
                        Status pesanan akan otomatis diubah menjadi <strong>SELESAI</strong> setelah upload
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewDetail(data) {
    const html = `
        <table class="table table-borderless">
            <tr><td><strong>ID Pesanan:</strong></td><td>#${data.id}</td></tr>
            <tr><td><strong>User:</strong></td><td>${data.username} (${data.email})</td></tr>
            <tr><td><strong>Penjoki:</strong></td><td>${data.penjoki_nama}</td></tr>
            <tr><td><strong>Game:</strong></td><td>${data.game}</td></tr>
            <tr><td><strong>Detail Tugas:</strong></td><td>${data.detail_tugas}</td></tr>
            <tr><td><strong>Kontak:</strong></td><td>${data.kontak}</td></tr>
            <tr><td><strong>Nominal:</strong></td><td>${formatRupiah(data.nominal)}</td></tr>
            <tr><td><strong>Status Pembayaran:</strong></td><td><span class="badge badge-info">${data.status_pembayaran}</span></td></tr>
            <tr><td><strong>Status Pengerjaan:</strong></td><td><span class="badge badge-primary">${data.status_pengerjaan}</span></td></tr>
        </table>
    `;
    document.getElementById('detailContent').innerHTML = html;
    $('#modalDetail').modal('show');
}

function updateStatus(id) {
    document.getElementById('status_pesanan_id').value = id;
    $('#modalStatus').modal('show');
}

function uploadHasil(id) {
    document.getElementById('hasil_pesanan_id').value = id;
    $('#modalHasil').modal('show');
}

function formatRupiah(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>