<?php
/**
 * User - Rating & Review
 * Form untuk memberikan rating dan review setelah pesanan selesai
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/functions.php';
require_once __DIR__ . '/../lib/csrf.php';

requireUser();

$pageTitle = 'Beri Rating';
$userId = getUserId();

// Get pesanan_id
$pesanan_id = $_GET['pesanan_id'] ?? null;

if (!$pesanan_id) {
    redirect('/sistem-joki/user/pesanan.php', 'ID pesanan tidak valid', 'error');
}

// Validasi pesanan
$pesanan = fetchOne("
    SELECT p.*, pj.nama as penjoki_nama, pj.foto, pj.id as penjoki_id
    FROM pemesanan p
    JOIN penjoki pj ON p.penjoki_id = pj.id
    WHERE p.id = ? AND p.user_id = ?
", [$pesanan_id, $userId]);

if (!$pesanan) {
    redirect('/sistem-joki/user/pesanan.php', 'Pesanan tidak ditemukan', 'error');
}

// Validasi status
if ($pesanan['status_pengerjaan'] !== 'SELESAI') {
    redirect('/sistem-joki/user/pesanan.php?id=' . $pesanan_id, 'Rating hanya bisa diberikan setelah pesanan selesai', 'error');
}

if ($pesanan['rating']) {
    redirect('/sistem-joki/user/pesanan.php?id=' . $pesanan_id, 'Anda sudah memberikan rating untuk pesanan ini', 'info');
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $rating = (int)$_POST['rating'];
    $review = clean($_POST['review']);
    
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = 'Rating harus antara 1-5';
    } elseif (empty($review)) {
        $_SESSION['error'] = 'Review tidak boleh kosong';
    } else {
        try {
            // Update rating & review
            execute("UPDATE pemesanan SET rating = ?, review = ? WHERE id = ?", 
                [$rating, $review, $pesanan_id]);
            
            // Notifikasi ke admin
            $adminId = fetchOne("SELECT id FROM users WHERE role = 'admin' LIMIT 1")['id'];
            createNotification(
                $adminId, 
                getUsername() . " memberikan rating $rating/5 untuk pesanan #$pesanan_id", 
                'info'
            );
            
            redirect('/sistem-joki/user/pesanan.php?id=' . $pesanan_id, 
                'Terima kasih! Rating dan review Anda telah tersimpan', 
                'success');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal menyimpan rating: ' . $e->getMessage();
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
                <li class="breadcrumb-item"><a href="/user/pesanan.php">Pesanan</a></li>
                <li class="breadcrumb-item active">Beri Rating</li>
            </ol>
        </nav>
        
        <?php displayFlash(); ?>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-star"></i> Beri Rating & Review
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Info Pesanan -->
                        <div class="text-center mb-4 pb-4 border-bottom">
                            <?php if (!empty($pesanan['foto'])): ?>
                                <img 
                                    src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($pesanan['foto']) ?>"
                                    alt="Foto Penjoki"
                                    class="rounded-circle mb-3"
                                    style="
                                        width: 100px;
                                        height: 100px;
                                        object-fit: cover;
                                        border: 4px solid #f8f9fc;
                                    "
                                >
                            <?php else: ?>
                                <div 
                                    class="rounded-circle bg-secondary text-white mx-auto mb-3"
                                    style="
                                        width: 100px;
                                        height: 100px;
                                        line-height: 100px;
                                        font-size: 2.5rem;
                                    "
                                >
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <h4 class="mb-2"><?= clean($pesanan['penjoki_nama']) ?></h4>
                            <p class="text-muted mb-1">
                                <i class="fas fa-gamepad"></i> <?= clean($pesanan['game']) ?>
                            </p>
                            <p class="text-muted mb-0">
                                Pesanan #<?= $pesanan['id'] ?> - <?= formatRupiah($pesanan['nominal']) ?>
                            </p>
                        </div>
                        
                        <!-- Form Rating -->
                        <form method="POST" id="ratingForm">
                            <?= csrfField() ?>
                            
                            <div class="form-group text-center">
                                <label class="d-block mb-3">
                                    <h5>Bagaimana pengalaman Anda?</h5>
                                    <small class="text-muted">Klik bintang untuk memberikan rating</small>
                                </label>
                                
                                <!-- Star Rating -->
                                <div class="star-rating mb-3">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5" title="5 bintang">★</label>
                                    
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 bintang">★</label>
                                    
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 bintang">★</label>
                                    
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 bintang">★</label>
                                    
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 bintang">★</label>
                                </div>
                                
                                <div id="ratingText" class="text-muted mb-3"></div>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <h6>Ceritakan pengalaman Anda *</h6>
                                    <small class="text-muted">Review Anda akan membantu pengguna lain</small>
                                </label>
                                <textarea name="review" class="form-control" rows="6" 
                                          placeholder="Bagikan pengalaman Anda dengan penjoki ini. Apakah hasilnya memuaskan? Apakah komunikasinya baik? Apa yang Anda sukai?" 
                                          required></textarea>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Tips menulis review yang baik:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Jelaskan apa yang Anda sukai atau tidak sukai</li>
                                    <li>Berikan detail spesifik tentang hasil kerja penjoki</li>
                                    <li>Ceritakan tentang komunikasi dan profesionalitas</li>
                                    <li>Jujur dan konstruktif dalam penilaian Anda</li>
                                </ul>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <a href="/sistem-joki/user/pesanan.php?id=<?= $pesanan_id ?>" 
                                       class="btn btn-secondary btn-block">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <button type="submit" class="btn btn-primary btn-block" id="btnSubmit">
                                        <i class="fas fa-paper-plane"></i> Kirim Rating & Review
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Preview Rating -->
                <div class="card mt-3" id="previewCard" style="display: none;">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Preview Rating Anda</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div class="mr-3">
                                <div class="rounded-circle bg-primary text-white" 
                                     style="width: 50px; height: 50px; line-height: 50px; text-align: center;">
                                    <?= strtoupper(substr(getUsername(), 0, 1)) ?>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?= getUsername() ?></h6>
                                <div class="mb-2" id="previewStars"></div>
                                <p class="mb-0" id="previewReview"></p>
                                <small class="text-muted">Baru saja</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Star Rating CSS */
.star-rating {
    direction: rtl;
    display: inline-block;
    font-size: 3rem;
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label {
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input[type="radio"]:checked ~ label {
    color: #ffc107;
}
</style>

<script>
const ratingTexts = {
    5: '⭐ Luar Biasa! Sangat Memuaskan',
    4: '⭐ Bagus! Sangat Baik',
    3: '⭐ Cukup Baik',
    2: '⭐ Kurang Memuaskan',
    1: '⭐ Sangat Mengecewakan'
};

// Update rating text
document.querySelectorAll('input[name="rating"]').forEach(input => {
    input.addEventListener('change', function() {
        const rating = this.value;
        document.getElementById('ratingText').innerHTML = 
            `<h5 class="text-primary">${ratingTexts[rating]}</h5>`;
        updatePreview();
    });
});

// Update preview
const reviewInput = document.querySelector('textarea[name="review"]');
if (reviewInput) {
    reviewInput.addEventListener('input', updatePreview);
}

function updatePreview() {
    const rating = document.querySelector('input[name="rating"]:checked');
    const review = reviewInput.value;
    
    if (rating && review.length > 10) {
        document.getElementById('previewCard').style.display = 'block';
        
        // Generate stars
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= parseInt(rating.value) ? 
                '<i class="fas fa-star text-warning"></i> ' : 
                '<i class="far fa-star text-warning"></i> ';
        }
        document.getElementById('previewStars').innerHTML = stars;
        document.getElementById('previewReview').textContent = review;
    } else {
        document.getElementById('previewCard').style.display = 'none';
    }
}

// Form validation
document.getElementById('ratingForm').addEventListener('submit', function(e) {
    const rating = document.querySelector('input[name="rating"]:checked');
    const review = reviewInput.value.trim();
    
    if (!rating) {
        e.preventDefault();
        alert('Silakan pilih rating bintang terlebih dahulu');
        return false;
    }
    
    if (review.length < 10) {
        e.preventDefault();
        alert('Review minimal 10 karakter');
        return false;
    }
    
    // Disable submit button
    document.getElementById('btnSubmit').disabled = true;
    document.getElementById('btnSubmit').innerHTML = 
        '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
});
</script>

<?php include __DIR__ . '/../views/default/footer.php'; ?>