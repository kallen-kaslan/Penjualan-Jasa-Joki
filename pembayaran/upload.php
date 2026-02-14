<?php
/**
 * Upload Bukti Pembayaran
 * User upload bukti transfer untuk pesanan
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Upload Bukti Pembayaran';
$userId = getUserId();

// Get pesanan_id dari URL
$pesanan_id = $_GET['id'] ?? null;

if (!$pesanan_id) {
    redirect('/sistem-joki/user/pesanan.php', 'ID pesanan tidak valid', 'error');
}

// Validasi kepemilikan pesanan
$pesanan = fetchOne("
    SELECT p.*, pj.nama as penjoki_nama, pj.harga_per_jam 
    FROM pemesanan p 
    JOIN penjoki pj ON p.penjoki_id = pj.id 
    WHERE p.id = ? AND p.user_id = ?
", [$pesanan_id, $userId]);

if (!$pesanan) {
    redirect('/sistem-joki/user/pesanan.php', 'Pesanan tidak ditemukan', 'error');
}

// Cek apakah sudah tervalidasi
if ($pesanan['status_pembayaran'] === 'DEAL') {
    redirect('/sistem-joki/user/pesanan.php?id=' . $pesanan_id, 'Pembayaran sudah tervalidasi', 'info');
}

// Process Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    if (!isset($_FILES['bukti_bayar']) || $_FILES['bukti_bayar']['error'] === UPLOAD_ERR_NO_FILE) {
        $_SESSION['error'] = 'Silakan pilih file bukti pembayaran';
    } else {
        $uploadResult = uploadFile(
            $_FILES['bukti_bayar'], 
            __DIR__ . '/../uploads/bukti_bayar', 
            ['jpg', 'jpeg', 'png', 'pdf']
        );
        
        if ($uploadResult['success']) {
            try {
                // Hapus bukti bayar lama jika ada
                if ($pesanan['bukti_bayar']) {
                    deleteFile(__DIR__ . '/../uploads/bukti_bayar/' . $pesanan['bukti_bayar']);
                }
                
                // Update bukti bayar
                execute("UPDATE pemesanan SET bukti_bayar = ? WHERE id = ?", 
                    [$uploadResult['filename'], $pesanan_id]);
                
                // Buat notifikasi ke admin
                $adminId = fetchOne("SELECT id FROM users WHERE role = 'admin' LIMIT 1")['id'];
                createNotification(
                    $adminId, 
                    "User " . getUsername() . " telah mengupload bukti pembayaran untuk pesanan #$pesanan_id", 
                    'info'
                );
                
                redirect('/sistem-joki/user/pesanan.php?id=' . $pesanan_id, 
                    'Bukti pembayaran berhasil diupload. Menunggu validasi admin.', 
                    'success');
            } catch (Exception $e) {
                $_SESSION['error'] = 'Gagal menyimpan bukti pembayaran: ' . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = $uploadResult['message'];
        }
    }
}

include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistem-joki/user/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/sistem-joki/user/pesanan.php">Pesanan</a></li>
                <li class="breadcrumb-item active">Upload Bukti Bayar</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <!-- Detail Pesanan -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Detail Pesanan #<?= $pesanan['id'] ?></h6>
                            <table class="table table-sm table-borderless mb-0 text-dark">
                                <tr>
                                    <td width="150"><strong>Penjoki:</strong></td>
                                    <td><?= clean($pesanan['penjoki_nama']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Game:</strong></td>
                                    <td><?= clean($pesanan['game']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Total Bayar:</strong></td>
                                    <td><strong class="text-danger"><?= formatRupiah($pesanan['nominal']) ?></strong></td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Form Upload -->
                        <form method="POST" enctype="multipart/form-data">
                            <?= csrfField() ?>
                            
                            <div class="form-group">
                                <label>Pilih Bukti Pembayaran *</label>
                                <input type="file" name="bukti_bayar" class="form-control-file" 
                                       accept="image/*,application/pdf" required>
                                <small class="form-text text-muted">
                                    Format: JPG, PNG, PDF | Max: 5MB
                                </small>
                            </div>
                            
                            <?php if ($pesanan['bukti_bayar']): ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>Bukti pembayaran sebelumnya:</strong><br>
                                    <a href="/sistem-joki/uploads/bukti_bayar/<?= $pesanan['bukti_bayar'] ?>" target="_blank">
                                        <i class="fas fa-file"></i> Lihat bukti sebelumnya
                                    </a>
                                    <p class="mb-0 mt-2 small">Upload file baru akan mengganti bukti sebelumnya</p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="alert alert-warning">
                                <strong><i class="fas fa-shield-alt"></i> Informasi Penting:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Pastikan bukti transfer jelas dan terbaca</li>
                                    <li>Nominal transfer harus sesuai dengan total pembayaran</li>
                                    <li>Bukti akan divalidasi oleh admin dalam 1x24 jam</li>
                                    <li>Jangan transfer ke rekening pribadi penjoki</li>
                                </ul>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                            </button>
                            
                            <a href="/sistem-joki/user/pesanan.php?id=<?= $pesanan_id ?>" class="btn btn-secondary btn-block mt-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Info Pembayaran -->
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-university"></i> Info Rekening
                    </div>
                    <div class="card-body">
                        <h6>Bank Transfer</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>Bank:</strong></td>
                                <td>BCA</td>
                            </tr>
                            <tr>
                                <td><strong>No. Rek:</strong></td>
                                <td>1234567890</td>
                            </tr>
                            <tr>
                                <td><strong>A/n:</strong></td>
                                <td>PT Sistem Penjoki</td>
                            </tr>
                        </table>
                        
                        <hr>
                        
                        <h6>E-Wallet</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>GoPay:</strong></td>
                                <td>081234567890</td>
                            </tr>
                            <tr>
                                <td><strong>OVO:</strong></td>
                                <td>081234567890</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-question-circle"></i> Bantuan
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Bukti ditolak?</strong></p>
                        <p class="small mb-3">Pastikan foto jelas, nominal sesuai, dan informasi lengkap terlihat</p>
                        
                        <p class="mb-2"><strong>Butuh bantuan?</strong></p>
                        <p class="small mb-0">
                            <i class="fab fa-whatsapp text-success"></i> WhatsApp: 081234567890<br>
                            <i class="fas fa-envelope"></i> Email: support@sistempenjoki.com
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>