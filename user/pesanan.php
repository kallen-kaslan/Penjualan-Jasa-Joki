<?php
/**
 * User - Daftar & Detail Pesanan
 * Melihat status pesanan dan memberikan rating
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Pesanan Saya';
$userId = getUserId();

// Check if need to show WA popup
$showWaPopup = $_SESSION['show_wa_popup'] ?? false;
$popupPesananId = $_SESSION['pesanan_id'] ?? null;
$popupPenjokiNama = $_SESSION['penjoki_nama'] ?? '';

if ($showWaPopup) {
    unset($_SESSION['show_wa_popup']);
    unset($_SESSION['pesanan_id']);
    unset($_SESSION['penjoki_nama']);
}

// Detail view single pesanan
$detailId = $_GET['id'] ?? null;

if ($detailId) {
    $pesanan = fetchOne("
        SELECT p.*, pj.nama as penjoki_nama, pj.foto, pj.sosmed, pj.rating_avg
        FROM pemesanan p
        JOIN penjoki pj ON p.penjoki_id = pj.id
        WHERE p.id = ? AND p.user_id = ?
    ", [$detailId, $userId]);
    
    if (!$pesanan) {
        redirect('/sistem-joki/user/pesanan.php', 'Pesanan tidak ditemukan', 'error');
    }
}

// Get semua pesanan user
$allPesanan = fetchAll("
    SELECT p.*, pj.nama as penjoki_nama, pj.foto
    FROM pemesanan p
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
", [$userId]);

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Pesanan Saya</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <?php if ($detailId && $pesanan): ?>
            <!-- DETAIL VIEW -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-receipt"></i> Detail Pesanan #<?= $pesanan['id'] ?>
                </h1>
                <a href="/user/pesanan.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="200"><strong>ID Pesanan:</strong></td>
                                    <td>#<?= $pesanan['id'] ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Game:</strong></td>
                                    <td><?= clean($pesanan['game']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Detail Tugas:</strong></td>
                                    <td><?= nl2br(clean($pesanan['detail_tugas'])) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Penjoki:</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($pesanan['foto']): ?>
                                                <img src="/sistem-joki/uploads/foto_penjoki/<?= $pesanan['foto'] ?>" 
                                                     class="rounded-circle mr-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= clean($pesanan['penjoki_nama']) ?></strong><br>
                                                <small class="text-muted"><?= clean($pesanan['sosmed']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Nominal:</strong></td>
                                    <td><strong class="text-primary"><?= formatRupiah($pesanan['nominal']) ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Status Pembayaran:</strong></td>
                                    <td>
                                        <span class="badge badge-lg <?= getStatusBadge($pesanan['status_pembayaran']) ?>">
                                            <?= $pesanan['status_pembayaran'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status Pengerjaan:</strong></td>
                                    <td>
                                        <span class="badge badge-lg <?= getStatusBadge($pesanan['status_pengerjaan']) ?>">
                                            <?= $pesanan['status_pengerjaan'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Pesan:</strong></td>
                                    <td><?= formatTanggal($pesanan['created_at']) ?></td>
                                </tr>
                            </table>
                            
                            <!-- Action Buttons -->
                            <hr>
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if ($pesanan['status_pembayaran'] === 'MENUNGGU' && $pesanan['nominal'] == 0): ?>
                                    <!-- Belum ada penawaran dari admin -->
                                    <a href="https://wa.me/6281234567890?text=Halo%20admin%2C%20saya%20ingin%20diskusi%20pesanan%20%23<?= $pesanan['id'] ?>%20untuk%20<?= urlencode($pesanan['game']) ?>" 
                                       target="_blank" class="btn btn-success">
                                        <i class="fab fa-whatsapp"></i> Hubungi Admin via WA
                                    </a>
                                    <div class="alert alert-warning w-100 mt-2">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Menunggu Penawaran:</strong><br>
                                        Silakan diskusi estimasi harga & waktu dengan admin via WhatsApp. 
                                        Admin akan mengirimkan penawaran ke notifikasi Anda.
                                    </div>
                                <?php elseif ($pesanan['status_pembayaran'] === 'MENUNGGU' && $pesanan['nominal'] > 0): ?>
                                    <!-- Sudah ada penawaran, belum bayar -->
                                    <div class="alert alert-success w-100">
                                        <h6><i class="fas fa-check-circle"></i> Penawaran Diterima!</h6>
                                        <p class="mb-2">Admin telah mengirimkan penawaran untuk pesanan ini:</p>
                                        <ul class="mb-2">
                                            <li><strong>Harga:</strong> <?= formatRupiah($pesanan['nominal']) ?></li>
                                            <li><strong>Estimasi:</strong> Sesuai diskusi dengan admin</li>
                                        </ul>
                                        <p class="mb-0">Silakan lanjutkan pembayaran untuk memulai pengerjaan.</p>
                                    </div>
                                    <!-- Tombol QRIS Payment -->
                                    <a href="/sistem-joki/user/checkout.php?order_id=<?= $pesanan['id'] ?>" class="btn btn-primary btn-lg">
                                        <i class="fas fa-qrcode"></i> Bayar via QRIS
                                    </a>
                                    <a href="/sistem-joki/pembayaran/upload.php?id=<?= $pesanan['id'] ?>" class="btn btn-warning btn-lg">
                                        <i class="fas fa-upload"></i> Upload Bukti Manual
                                    </a>
                                <?php elseif ($pesanan['status_pembayaran'] === 'MENUNGGU'): ?>
                                    <a href="/sistem-joki/user/checkout.php?order_id=<?= $pesanan['id'] ?>" class="btn btn-primary">
                                        <i class="fas fa-qrcode"></i> Bayar via QRIS
                                    </a>
                                    <a href="/sistem-joki/pembayaran/upload.php?id=<?= $pesanan['id'] ?>" class="btn btn-warning">
                                        <i class="fas fa-upload"></i> Upload Bukti Bayar
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['bukti_bayar']): ?>
                                    <a href="/sistem-joki/uploads/bukti_bayar/<?= $pesanan['bukti_bayar'] ?>" 
                                       target="_blank" class="btn btn-info">
                                        <i class="fas fa-image"></i> Lihat Bukti Bayar
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['bukti_hasil']): ?>
                                    <a href="/sistem-joki/uploads/hasil_joki/<?= $pesanan['bukti_hasil'] ?>" 
                                       download class="btn btn-success">
                                        <i class="fas fa-download"></i> Download Hasil
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['status_pengerjaan'] === 'SELESAI' && !$pesanan['rating']): ?>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalRating">
                                        <i class="fas fa-star"></i> Beri Rating
                                    </button>
                                <?php endif; ?>

                                <!-- Repeat Order -->
                                <form method="POST" action="/sistem-joki/user/repeat_order.php" class="d-inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="parent_order_id" value="<?= $pesanan['id'] ?>">
                                    <button type="submit" class="btn btn-warning"
                                            onclick="return confirm('Buat order baru dengan data yang sama?')">
                                        <i class="fas fa-redo"></i> Ulangi Order
                                    </button>
                                </form>

                                <!-- Komplain -->
                                <?php if ($pesanan['status_pengerjaan'] !== 'MENUNGGU'): ?>
                                <a href="/sistem-joki/user/komplain.php" class="btn btn-danger">
                                    <i class="fas fa-exclamation-circle"></i> Ajukan Komplain
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rating & Review jika sudah ada -->
                    <?php if ($pesanan['rating']): ?>
                        <div class="card">
                            <div class="card-header bg-warning">
                                <h5 class="mb-0"><i class="fas fa-star"></i> Rating & Review Anda</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $pesanan['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                    <?php endfor; ?>
                                    <span class="ml-2"><strong><?= $pesanan['rating'] ?>/5</strong></span>
                                </div>
                                <p class="mb-0"><?= nl2br(clean($pesanan['review'])) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar Timeline -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-history"></i> Timeline Pesanan</h6>
                        </div>
                        <div class="card-body">
                            <ul class="timeline">
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong>Pesanan Dibuat</strong><br>
                                    <small class="text-muted"><?= formatTanggal($pesanan['created_at']) ?></small>
                                </li>
                                
                                <?php if ($pesanan['bukti_bayar']): ?>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <strong>Bukti Bayar Diupload</strong><br>
                                        <small class="text-muted"><?= formatTanggal($pesanan['updated_at']) ?></small>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['status_pembayaran'] === 'DEAL'): ?>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <strong>Pembayaran Tervalidasi</strong><br>
                                        <small class="text-muted">Admin</small>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['status_pengerjaan'] === 'PROSES'): ?>
                                    <li class="mb-3">
                                        <i class="fas fa-spinner text-warning"></i>
                                        <strong>Sedang Dikerjakan</strong><br>
                                        <small class="text-muted">Penjoki sedang memproses</small>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if ($pesanan['status_pengerjaan'] === 'SELESAI'): ?>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <strong>Pesanan Selesai</strong><br>
                                        <small class="text-muted">Hasil tersedia untuk didownload</small>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- LIST VIEW -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-list"></i> Pesanan Saya
                </h1>
                <a href="/sistem-joki/user/pesan.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Pesanan Baru
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if (empty($allPesanan)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada Pesanan</h5>
                            <p class="text-muted">Mulai pesan joki untuk game favorit Anda</p>
                            <a href="/user/pesan.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Buat Pesanan
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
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
                                    <?php foreach ($allPesanan as $p): ?>
                                        <tr>
                                            <td><strong>#<?= $p['id'] ?></strong></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if ($p['foto']): ?>
                                                        <img src="/sistem-joki/uploads/foto_penjoki/<?= $p['foto'] ?>" 
                                                             class="rounded-circle mr-2" 
                                                             style="width: 30px; height: 30px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <?= clean($p['penjoki_nama']) ?>
                                                </div>
                                            </td>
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
                                                <a href="/sistem-joki/user/pesanan.php?id=<?= $p['id'] ?>" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                <!-- Repeat Order -->
                                                <form method="POST" action="/sistem-joki/user/repeat_order.php" class="d-inline">
                                                    <?= csrfField() ?>
                                                    <input type="hidden" name="parent_order_id" value="<?= $p['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-warning"
                                                            onclick="return confirm('Ulangi order ini? Order baru akan dibuat dengan data yang sama.')">
                                                        <i class="fas fa-redo"></i> Ulangi
                                                    </button>
                                                </form>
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

<!-- WhatsApp Popup Modal (Auto Show) -->
<?php if ($showWaPopup && $popupPesananId): ?>
<div class="modal fade" id="waModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fab fa-whatsapp"></i> Pesanan Berhasil Dibuat!
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fab fa-whatsapp fa-5x text-success mb-3"></i>
                <h5>Pesanan #<?= $popupPesananId ?></h5>
                <p class="text-muted mb-4">Penjoki: <?= clean($popupPenjokiNama) ?></p>
                
                <div class="alert alert-info text-left">
                    <strong>Langkah Selanjutnya:</strong>
                    <ol class="mb-0 mt-2 pl-3">
                        <li>Hubungi admin via WhatsApp</li>
                        <li>Diskusikan estimasi harga & waktu</li>
                        <li>Admin akan kirim penawaran ke notifikasi Anda</li>
                        <li>Review & lanjutkan pembayaran</li>
                    </ol>
                </div>
                
                <a href="https://wa.me/6281234567890?text=Halo%20admin%2C%20saya%20baru%20saja%20membuat%20pesanan%20%23<?= $popupPesananId ?>%20untuk%20<?= urlencode($popupPenjokiNama) ?>.%20Saya%20ingin%20diskusi%20tentang%20harga%20dan%20estimasi%20waktu%20pengerjaan." 
                   target="_blank" class="btn btn-success btn-lg btn-block mb-2">
                    <i class="fab fa-whatsapp"></i> Chat Admin Sekarang
                </a>
                
                <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#waModal').modal('show');
});
</script>
<?php endif; ?>

<?php if ($detailId && $pesanan && $pesanan['status_pengerjaan'] === 'SELESAI' && !$pesanan['rating']): ?>
<!-- Modal Rating -->
<div class="modal fade" id="modalRating" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="GET" action="/sistem-joki/user/rating.php">
                <input type="hidden" name="pesanan_id" value="<?= $pesanan['id'] ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-star"></i> Beri Rating & Review</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <p>Bagaimana pengalaman Anda dengan penjoki <strong><?= clean($pesanan['penjoki_nama']) ?></strong>?</p>
                    <p class="text-muted">Rating dan review Anda sangat membantu pengguna lain</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Nanti Saja</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-star"></i> Beri Rating
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../views/default/footer.php'; ?>