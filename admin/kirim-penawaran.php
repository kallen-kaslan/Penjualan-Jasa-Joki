<?php
/**
 * Admin - Kirim Penawaran ke User
 * Admin input harga & estimasi setelah diskusi WA
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireAdmin();

// Get pesanan_id
$pesanan_id = $_GET['id'] ?? null;

if (!$pesanan_id) {
    redirect('/sistem-joki/admin/pemesanan.php', 'ID pesanan tidak valid', 'error');
}

// Get pesanan detail
$pesanan = fetchOne("
    SELECT p.*, u.username, u.email, pj.nama as penjoki_nama
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.id = ?
", [$pesanan_id]);

if (!$pesanan) {
    redirect('/sistem-joki/admin/pemesanan.php', 'Pesanan tidak ditemukan', 'error');
}

// Check if already has offer
if ($pesanan['nominal'] > 0) {
    redirect('/sistem-joki/admin/pemesanan.php', 'Penawaran sudah dikirim untuk pesanan ini', 'warning');
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $nominal = str_replace('.', '', clean($_POST['nominal']));
    $estimasi_hari = (int)$_POST['estimasi_hari'];
    $catatan = clean($_POST['catatan'] ?? '');
    
    if ($nominal < 1000) {
        $_SESSION['error'] = 'Nominal minimal Rp 1.000';
    } elseif ($estimasi_hari < 1) {
        $_SESSION['error'] = 'Estimasi minimal 1 hari';
    } else {
        try {
            // Update nominal pesanan
            execute("UPDATE pemesanan SET nominal = ? WHERE id = ?", [$nominal, $pesanan_id]);
            
            // Buat notifikasi penawaran ke user
            $pesan = "📋 PENAWARAN PESANAN #$pesanan_id\n\n" .
                     "Game: {$pesanan['game']}\n" .
                     "Penjoki: {$pesanan['penjoki_nama']}\n" .
                     "Harga: " . formatRupiah($nominal) . "\n" .
                     "Estimasi: $estimasi_hari hari kerja\n\n";
            
            if ($catatan) {
                $pesan .= "Catatan: $catatan\n\n";
            }
            
            $pesan .= "Klik 'Lihat Detail' untuk melanjutkan pembayaran.|{$pesanan_id}";
            
            createNotification($pesanan['user_id'], $pesan, 'success');
            
            redirect('/sistem-joki/admin/pemesanan.php', 'Penawaran berhasil dikirim ke user', 'success');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal mengirim penawaran: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Kirim Penawaran';
include __DIR__ . '/../views/default/header.php';
?>

<?php include __DIR__ . '/../views/default/sidebar.php'; ?>

<div id="page-content-wrapper" class="w-100">
    <?php include __DIR__ . '/../views/default/topnav.php'; ?>
    
    <div class="container-fluid p-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/pemesanan.php">Pemesanan</a></li>
                <li class="breadcrumb-item active">Kirim Penawaran</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-paper-plane"></i> Kirim Penawaran ke User
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Info Pesanan -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Informasi Pesanan</h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td width="150"><strong>ID Pesanan:</strong></td>
                                    <td>#<?= $pesanan['id'] ?></td>
                                </tr>
                                <tr>
                                    <td><strong>User:</strong></td>
                                    <td><?= clean($pesanan['username']) ?> (<?= clean($pesanan['email']) ?>)</td>
                                </tr>
                                <tr>
                                    <td><strong>Penjoki:</strong></td>
                                    <td><?= clean($pesanan['penjoki_nama']) ?></td>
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
                                    <td><strong>Kontak User:</strong></td>
                                    <td>
                                        <?= clean($pesanan['kontak']) ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $pesanan['kontak']) ?>" 
                                           target="_blank" class="btn btn-sm btn-success ml-2">
                                            <i class="fab fa-whatsapp"></i> Chat
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Form Penawaran -->
                        <form method="POST">
                            <?= csrfField() ?>
                            
                            <div class="form-group">
                                <label><strong>Harga yang Disepakati *</strong></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="text" name="nominal" id="nominal" class="form-control" 
                                           placeholder="0" required oninput="formatRupiahInput(this)">
                                </div>
                                <small class="text-muted">Harga hasil diskusi dengan customer via WhatsApp</small>
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Estimasi Waktu Pengerjaan *</strong></label>
                                <div class="input-group">
                                    <input type="number" name="estimasi_hari" class="form-control" 
                                           min="1" value="3" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">Hari Kerja</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Catatan Tambahan (Opsional)</label>
                                <textarea name="catatan" class="form-control" rows="3" 
                                          placeholder="Contoh: Harap transfer DP 50% terlebih dahulu, sisa pembayaran setelah selesai"></textarea>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Yang akan terjadi setelah kirim:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>User akan menerima notifikasi penawaran</li>
                                    <li>User bisa lihat detail harga & estimasi</li>
                                    <li>User bisa langsung upload bukti pembayaran</li>
                                    <li>Anda akan menerima notifikasi saat user upload bukti</li>
                                </ul>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="/sistem-joki/admin/pemesanan.php" class="btn btn-secondary btn-block">
                                        <i class="fas fa-arrow-left"></i> Batal
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-success btn-block">
                                        <i class="fas fa-paper-plane"></i> Kirim Penawaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/default/footer.php'; ?>