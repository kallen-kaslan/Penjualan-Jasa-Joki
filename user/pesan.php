<?php
/**
 * User - Form Pemesanan (Simplified)
 * User pesan penjoki tanpa harga, nanti diskusi via WA
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Pesan Penjoki';
$userId = getUserId();

// Get penjoki_id dari URL
$selectedPenjokiId = $_GET['penjoki_id'] ?? null;

// Get semua penjoki aktif
$penjokiList = fetchAll("SELECT * FROM penjoki WHERE status_aktif = 1 ORDER BY rating_avg DESC");

// Jika ada penjoki yang dipilih, ambil detailnya
$selectedPenjoki = null;
if ($selectedPenjokiId) {
    $selectedPenjoki = fetchOne("SELECT * FROM penjoki WHERE id = ? AND status_aktif = 1", [$selectedPenjokiId]);
}

// Get user info untuk pre-fill kontak
$userInfo = getUserInfo($userId);
$defaultKontak = $userInfo['no_wa'] ?? $userInfo['email'];

// Process Form - Create order tanpa nominal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $penjoki_id = clean($_POST['penjoki_id']);
    $game = clean($_POST['game']);
    $detail_tugas = clean($_POST['detail_tugas']);
    $kontak = clean($_POST['kontak']);
    
    // Validasi
    if (empty($penjoki_id) || empty($game) || empty($detail_tugas) || empty($kontak)) {
        $_SESSION['error'] = 'Semua field harus diisi';
    } else {
        $penjoki = fetchOne("SELECT * FROM penjoki WHERE id = ?", [$penjoki_id]);
        if (!$penjoki) {
            $_SESSION['error'] = 'Penjoki tidak ditemukan';
        } else {
            try {
                // Insert pesanan dengan nominal 0 (akan diisi admin setelah diskusi)
                $sql = "INSERT INTO pemesanan 
                        (user_id, penjoki_id, game, detail_tugas, kontak, nominal, status_pembayaran, status_pengerjaan) 
                        VALUES (?, ?, ?, ?, ?, 0, 'MENUNGGU', 'MENUNGGU')";
                
                $pesananId = insert($sql, [$userId, $penjoki_id, $game, $detail_tugas, $kontak]);
                
                // Log aktivitas
                addLog($userId, 'user', 'create_order', "Buat pesanan #{$pesananId} game: {$game} penjoki: {$penjoki['nama']}");
                
                // Buat notifikasi untuk admin
                $adminId = fetchOne("SELECT id FROM users WHERE role = 'admin' LIMIT 1")['id'];
                createNotification(
                    $adminId, 
                    "Pesanan baru #$pesananId dari " . getUsername() . " untuk game $game. Silakan hubungi customer untuk diskusi harga via WhatsApp.", 
                    'info'
                );
                
                // Set session untuk show WA popup
                $_SESSION['show_wa_popup'] = true;
                $_SESSION['pesanan_id'] = $pesananId;
                $_SESSION['penjoki_nama'] = $penjoki['nama'];
                
                redirect('/sistem-joki/user/pesanan.php?id=' . $pesananId, 'Pesanan berhasil dibuat! Silakan hubungi admin via WhatsApp untuk diskusi harga.', 'success');

            } catch (Exception $e) {
                $_SESSION['error'] = 'Gagal membuat pesanan: ' . $e->getMessage();
            }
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
                <li class="breadcrumb-item active">Pesan Penjoki</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Form Pemesanan Joki</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Informasi:</strong><br>
                            Setelah submit pesanan, Anda akan diarahkan untuk diskusi estimasi harga & waktu pengerjaan via WhatsApp dengan admin.
                        </div>
                        
                        <form method="POST" id="formPesanan">
                            <?= csrfField() ?>
                            
                            <!-- Pilih Penjoki -->
                            <div class="form-group">
                                <label>Pilih Penjoki *</label>
                                <select name="penjoki_id" id="penjoki_id" class="form-control" required onchange="updatePenjokiInfo()">
                                    <option value="">-- Pilih Penjoki --</option>
                                    <?php foreach ($penjokiList as $pj): ?>
                                        <option value="<?= $pj['id'] ?>" 
                                                data-nama="<?= clean($pj['nama']) ?>"
                                                data-spesialisasi="<?= clean($pj['spesialisasi_game']) ?>"
                                                data-rating="<?= $pj['rating_avg'] ?>"
                                                <?= $selectedPenjoki && $selectedPenjoki['id'] == $pj['id'] ? 'selected' : '' ?>>
                                            <?= clean($pj['nama']) ?> - <?= clean($pj['spesialisasi_game']) ?> 
                                            (⭐ <?= number_format($pj['rating_avg'], 1) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Info Penjoki -->
                            <div id="infoPenjoki" class="alert alert-info" style="display: none;">
                                <h6><i class="fas fa-user"></i> <span id="namaPenjoki"></span></h6>
                                <p class="mb-0"><strong>Spesialisasi:</strong> <span id="spesialisasiPenjoki"></span></p>
                                <p class="mb-0"><strong>Rating:</strong> ⭐ <span id="ratingPenjoki"></span>/5.0</p>
                            </div>
                            
                            <!-- Game -->
                            <div class="form-group">
                                <label>Nama Game *</label>
                                <input type="text" name="game" class="form-control" 
                                       placeholder="Contoh: Mobile Legends, PUBG Mobile, Valorant" required>
                            </div>
                            
                            <!-- Detail Tugas -->
                            <div class="form-group">
                                <label>Detail Tugas *</label>
                                <textarea name="detail_tugas" class="form-control" rows="5" 
                                          placeholder="Jelaskan detail tugas yang diinginkan:&#10;- Target rank yang diinginkan&#10;- Rank saat ini&#10;- Target waktu pengerjaan&#10;- Catatan khusus lainnya" 
                                          required></textarea>
                                <small class="form-text text-muted">
                                    Semakin detail informasi, semakin akurat estimasi harga dari admin
                                </small>
                            </div>
                            
                            <!-- Kontak -->
                            <div class="form-group">
                                <label>Kontak WhatsApp *</label>
                                <input type="text" name="kontak" class="form-control" 
                                       placeholder="08xxxxxxxxxx" value="<?= clean($defaultKontak) ?>" required>
                                <small class="form-text text-muted">Nomor WhatsApp untuk komunikasi dengan admin</small>
                            </div>
                            
                            <hr>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Alur Selanjutnya:</strong>
                                <ol class="mb-0 mt-2">
                                    <li>Klik "Buat Pesanan" di bawah ini</li>
                                    <li>Popup WhatsApp akan muncul untuk diskusi harga & estimasi</li>
                                    <li>Admin akan mengirimkan penawaran harga via notifikasi sistem</li>
                                    <li>Anda review penawaran dan lanjutkan pembayaran jika setuju</li>
                                    <li>Upload bukti pembayaran</li>
                                    <li>Tunggu validasi admin dan pesanan akan diproses</li>
                                </ol>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                <i class="fas fa-paper-plane"></i> Buat Pesanan & Hubungi Admin
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-whatsapp"></i> Kontak Admin
                    </div>
                    <div class="card-body text-center">
                        <i class="fab fa-whatsapp fa-4x text-success mb-3"></i>
                        <h5>Admin Support</h5>
                        <p class="text-muted">Hubungi kami untuk diskusi harga</p>
                        <a href="https://wa.me/6281217999262?text=Halo%20admin%2C%20saya%20sudah%20memesan%20jasa%20joki" 
                           target="_blank" class="btn btn-success btn-block">
                            <i class="fab fa-whatsapp"></i> Chat WhatsApp
                        </a>
                        <small class="text-muted mt-2 d-block">+62 812-1799-9262</small>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-info-circle"></i> Cara Memesan
                    </div>
                    <div class="card-body">
                        <ol class="pl-3">
                            <li class="mb-2">Isi form pemesanan</li>
                            <li class="mb-2">Hubungi admin via WhatsApp</li>
                            <li class="mb-2">Diskusi harga & estimasi waktu</li>
                            <li class="mb-2">Terima penawaran di notifikasi</li>
                            <li class="mb-2">Upload bukti pembayaran</li>
                            <li class="mb-2">Tunggu validasi admin</li>
                            <li class="mb-2">Penjoki proses pesanan</li>
                            <li>Download hasil & beri rating</li>
                        </ol>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-shield-alt"></i> Keamanan
                    </div>
                    <div class="card-body">
                        <p class="mb-2">✓ Harga transparan via diskusi</p>
                        <p class="mb-2">✓ Estimasi waktu yang jelas</p>
                        <p class="mb-2">✓ Penjoki terverifikasi</p>
                        <p class="mb-0">✓ Support 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updatePenjokiInfo() {
    const select = document.getElementById('penjoki_id');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        const nama = option.getAttribute('data-nama');
        const spesialisasi = option.getAttribute('data-spesialisasi');
        const rating = option.getAttribute('data-rating');
        
        document.getElementById('namaPenjoki').textContent = nama;
        document.getElementById('spesialisasiPenjoki').textContent = spesialisasi;
        document.getElementById('ratingPenjoki').textContent = parseFloat(rating).toFixed(1);
        document.getElementById('infoPenjoki').style.display = 'block';
    } else {
        document.getElementById('infoPenjoki').style.display = 'none';
    }
}

// Trigger saat load jika ada penjoki terpilih
document.addEventListener('DOMContentLoaded', function() {
    updatePenjokiInfo();
});
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>