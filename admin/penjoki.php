<?php
/**
 * Admin - Kelola Penjoki
 * CRUD untuk manajemen data penjoki
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

$pageTitle = 'Kelola Penjoki';

// Handle Actions
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// DELETE Penjoki
if ($action === 'delete' && $id) {
    try {
        // Hapus foto jika ada
        $penjoki = fetchOne("SELECT foto FROM penjoki WHERE id = ?", [$id]);
        if ($penjoki && $penjoki['foto']) {
            $fotoPath = __DIR__ . '/../uploads/foto_penjoki/' . $penjoki['foto'];
            deleteFile($fotoPath);
        }
        
        execute("DELETE FROM penjoki WHERE id = ?", [$id]);
        redirect('/sistem-joki/admin/penjoki.php', 'Penjoki berhasil dihapus', 'success');
    } catch (Exception $e) {
        redirect('/sistem-joki/admin/penjoki.php', 'Gagal menghapus penjoki: ' . $e->getMessage(), 'error');
    }
}

// TOGGLE Status Aktif
if ($action === 'toggle' && $id) {
    try {
        $current = fetchOne("SELECT status_aktif FROM penjoki WHERE id = ?", [$id]);
        $newStatus = $current['status_aktif'] ? 0 : 1;
        execute("UPDATE penjoki SET status_aktif = ? WHERE id = ?", [$newStatus, $id]);
        
        $msg = $newStatus ? 'Penjoki diaktifkan' : 'Penjoki dinonaktifkan';
        redirect('/sistem-joki/admin/penjoki.php', $msg, 'success');
    } catch (Exception $e) {
        redirect('/sistem-joki/admin/penjoki.php', 'Gagal mengubah status', 'error');
    }
}

// PROCESS ADD/EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $nama = clean($_POST['nama']);
    $spesialisasi = clean($_POST['spesialisasi_game']);
    $sosmed = clean($_POST['sosmed']);
    $deskripsi = clean($_POST['deskripsi']);
    $harga = str_replace('.', '', $_POST['harga_per_jam']);
    $status = isset($_POST['status_aktif']) ? 1 : 0;
    $edit_id = $_POST['id'] ?? null;
    
    // Upload foto jika ada
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['foto'], __DIR__ . '/../uploads/foto_penjoki', ['jpg', 'jpeg', 'png']);
        if ($uploadResult['success']) {
            $foto = $uploadResult['filename'];
            
            // Hapus foto lama jika edit
            if ($edit_id) {
                $old = fetchOne("SELECT foto FROM penjoki WHERE id = ?", [$edit_id]);
                if ($old && $old['foto']) {
                    deleteFile(__DIR__ . '/../uploads/foto_penjoki/' . $old['foto']);
                }
            }
        }
    }
    
    try {
        if ($edit_id) {
            // UPDATE
            if ($foto) {
                $sql = "UPDATE penjoki SET nama=?, spesialisasi_game=?, sosmed=?, deskripsi=?, 
                        harga_per_jam=?, status_aktif=?, foto=? WHERE id=?";
                execute($sql, [$nama, $spesialisasi, $sosmed, $deskripsi, $harga, $status, $foto, $edit_id]);
            } else {
                $sql = "UPDATE penjoki SET nama=?, spesialisasi_game=?, sosmed=?, deskripsi=?, 
                        harga_per_jam=?, status_aktif=? WHERE id=?";
                execute($sql, [$nama, $spesialisasi, $sosmed, $deskripsi, $harga, $status, $edit_id]);
            }
            redirect('/sistem-joki/admin/penjoki.php', 'Penjoki berhasil diupdate', 'success');
        } else {
            // INSERT
            $sql = "INSERT INTO penjoki (nama, spesialisasi_game, sosmed, deskripsi, harga_per_jam, status_aktif, foto) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            insert($sql, [$nama, $spesialisasi, $sosmed, $deskripsi, $harga, $status, $foto]);
            redirect('/sistem-joki/admin/penjoki.php', 'Penjoki berhasil ditambahkan', 'success');
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'Gagal menyimpan data: ' . $e->getMessage();
    }
}

// Get Data untuk Edit
$editData = null;
if ($action === 'edit' && $id) {
    $editData = fetchOne("SELECT * FROM penjoki WHERE id = ?", [$id]);
    if (!$editData) {
        redirect('/sistem-joki/admin/penjoki.php', 'Data tidak ditemukan', 'error');
    }
}

// Get All Penjoki dengan Pagination
$sqlList = "SELECT * FROM penjoki ORDER BY nama COLLATE utf8mb4_unicode_ci ASC";
$penjokiList = fetchAll($sqlList);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Kelola Penjoki</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-users"></i> Kelola Penjoki
            </h1>
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalPenjoki" onclick="resetForm()">
                <i class="fas fa-plus"></i> Tambah Penjoki
            </button>
        </div>
        
        <!-- Table Penjoki -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">Foto</th>
                                <th>Nama</th>
                                <th>Spesialisasi</th>
                                <th>Harga/Jam</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penjokiList)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data penjoki</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($penjokiList as $p): ?>
                                    <tr>
                                        <td>
                                        <?php if (!empty($p['foto'])): ?>
                                            <img 
                                                src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($p['foto']) ?>"
                                                alt="Foto Penjoki"
                                                width="50"
                                                height="50"
                                                style="object-fit:cover;border-radius:6px;"
                                            >
                                        <?php else: ?>
                                            <div style="
                                                width:50px;
                                                height:50px;
                                                background:#6c757d;
                                                color:#fff;
                                                display:flex;
                                                align-items:center;
                                                justify-content:center;
                                                border-radius:6px;
                                            ">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= clean($p['nama']) ?></strong><br>
                                            <small class="text-muted"><?= clean($p['sosmed']) ?></small>
                                        </td>
                                        <td><?= clean($p['spesialisasi_game']) ?></td>
                                        <td><?= formatRupiah($p['harga_per_jam']) ?></td>
                                        <td>
                                            <i class="fas fa-star text-warning"></i> 
                                            <?= number_format($p['rating_avg'], 2) ?>
                                        </td>
                                        <td>
                                            <?php if ($p['status_aktif']): ?>
                                                <span class="badge badge-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="editPenjoki(<?= htmlspecialchars(json_encode($p)) ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?action=toggle&id=<?= $p['id'] ?>" 
                                               class="btn btn-sm btn-warning"
                                               title="Toggle Status">
                                                <i class="fas fa-toggle-on"></i>
                                            </a>
                                            <a href="?action=delete&id=<?= $p['id'] ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirmDelete()">
                                                <i class="fas fa-trash"></i>
                                            </a>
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

<!-- Modal Add/Edit Penjoki -->
<div class="modal fade" id="modalPenjoki" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                <input type="hidden" name="id" id="edit_id">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Penjoki</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Penjoki *</label>
                                <input type="text" name="nama" id="nama" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Spesialisasi Game *</label>
                                <input type="text" name="spesialisasi_game" id="spesialisasi_game" 
                                       class="form-control" placeholder="ML, PUBG, Valorant" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Social Media</label>
                                <input type="text" name="sosmed" id="sosmed" 
                                       class="form-control" placeholder="@username">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga per Jam *</label>
                                <input type="text" name="harga_per_jam" id="harga_per_jam" 
                                       class="form-control" placeholder="50000" required
                                       oninput="formatRupiahInput(this)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Foto Penjoki</label>
                        <input type="file" name="foto" id="foto" class="form-control-file" accept="image/*">
                        <small class="text-muted">Max 5MB (JPG, PNG)</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="status_aktif" 
                                   name="status_aktif" checked>
                            <label class="custom-control-label" for="status_aktif">Status Aktif</label>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('edit_id').value = '';
    document.getElementById('modalTitle').textContent = 'Tambah Penjoki';
    document.querySelector('form').reset();
}

function editPenjoki(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('nama').value = data.nama;
    document.getElementById('spesialisasi_game').value = data.spesialisasi_game;
    document.getElementById('sosmed').value = data.sosmed || '';
    document.getElementById('harga_per_jam').value = new Intl.NumberFormat('id-ID').format(data.harga_per_jam);
    document.getElementById('deskripsi').value = data.deskripsi || '';
    document.getElementById('status_aktif').checked = data.status_aktif == 1;
    document.getElementById('modalTitle').textContent = 'Edit Penjoki';
    $('#modalPenjoki').modal('show');
}
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>