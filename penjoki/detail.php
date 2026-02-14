<?php
/**
 * Public - Detail Penjoki
 * Halaman detail penjoki dengan review
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/functions.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: /penjoki/list.php');
    exit;
}

// Get penjoki detail
$penjoki = fetchOne("SELECT * FROM penjoki WHERE id = ? AND status_aktif = 1", [$id]);

if (!$penjoki) {
    header('Location: /penjoki/list.php');
    exit;
}

// Get reviews
$reviews = fetchAll("
    SELECT p.rating, p.review, p.created_at, u.username
    FROM pemesanan p
    JOIN users u ON p.user_id = u.id
    WHERE p.penjoki_id = ? AND p.rating IS NOT NULL
    ORDER BY p.created_at DESC
    LIMIT 10
", [$id]);

// Count total reviews
$totalReviews = count($reviews);

// Calculate rating distribution
$ratingDist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach ($reviews as $r) {
    $ratingDist[$r['rating']]++;
}

$pageTitle = $penjoki['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Sistem Penjoki</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
        }
        
        .penjoki-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
        }
        
        .rating-bar {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .rating-bar-fill {
            height: 100%;
            background-color: #ffc107;
        }
        
        .review-card {
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="/">
                <i class="fas fa-gamepad"></i> Sistem Penjoki
            </a>
            <div class="ml-auto">
                <a href="/sistem-joki/penjoki/list.php" class="btn btn-outline-primary mr-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="/sistem-joki/login.php" class="btn btn-primary">Login</a>
            </div>
        </div>
    </nav>
    
    <!-- Header -->
    <div class="penjoki-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                <?php if (!empty($penjoki['foto'])): ?>
                    <img 
                        src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($penjoki['foto']) ?>"
                        alt="Foto Penjoki"
                        class="rounded-circle"
                        style="
                            width: 150px;
                            height: 150px;
                            object-fit: cover;
                            border: 5px solid rgba(255,255,255,0.3);
                        "
                    >
                <?php else: ?>
                    <div 
                        class="rounded-circle bg-white text-primary mx-auto"
                        style="
                            width: 150px;
                            height: 150px;
                            line-height: 150px;
                            font-size: 4rem;
                            border: 5px solid rgba(255,255,255,0.3);
                        "
                    >
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>
                </div>
                <div class="col-md-9">
                    <h1 class="display-4 mb-2"><?= clean($penjoki['nama']) ?></h1>
                    <p class="lead mb-3">
                        <i class="fas fa-gamepad"></i> <?= clean($penjoki['spesialisasi_game']) ?>
                    </p>
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-4">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= floor($penjoki['rating_avg'])): ?>
                                    <i class="fas fa-star text-warning"></i>
                                <?php elseif ($i - 0.5 <= $penjoki['rating_avg']): ?>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                <?php else: ?>
                                    <i class="far fa-star text-warning"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                            <span class="ml-2 h5 mb-0"><?= number_format($penjoki['rating_avg'], 2) ?>/5.00</span>
                        </div>
                        <div>
                            <span class="badge badge-light badge-pill px-3 py-2">
                                <?= $totalReviews ?> Review
                            </span>
                        </div>
                    </div>
                    <?php if ($penjoki['sosmed']): ?>
                        <p class="mb-2">
                            <i class="fas fa-at"></i> <?= clean($penjoki['sosmed']) ?>
                        </p>
                    <?php endif; ?>
                    <h3 class="text-warning mb-3">
                        <?= formatRupiah($penjoki['harga_per_jam']) ?><small>/jam</small>
                    </h3>
                    <a href="/sistem-joki/login.php" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container my-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Deskripsi -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Tentang Penjoki</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($penjoki['deskripsi']): ?>
                            <p><?= nl2br(clean($penjoki['deskripsi'])) ?></p>
                        <?php else: ?>
                            <p class="text-muted">Belum ada deskripsi.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Reviews -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-comments"></i> Review & Rating</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($reviews)): ?>
                            <p class="text-center text-muted py-4">Belum ada review</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-card card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">
                                                    <i class="fas fa-user-circle"></i> 
                                                    <?= clean($review['username']) ?>
                                                </h6>
                                                <div>
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <?= formatTanggal($review['created_at'], 'd M Y') ?>
                                            </small>
                                        </div>
                                        <p class="mb-0"><?= nl2br(clean($review['review'])) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Rating Summary -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Distribusi Rating</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <h2 class="display-4 mb-0"><?= number_format($penjoki['rating_avg'], 1) ?></h2>
                            <p class="text-muted mb-0">dari 5.0</p>
                            <p class="text-muted small"><?= $totalReviews ?> total review</p>
                        </div>
                        
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <div class="d-flex align-items-center mb-2">
                                <span class="mr-2" style="width: 60px;"><?= $i ?> bintang</span>
                                <div class="rating-bar flex-grow-1">
                                    <?php 
                                    $percentage = $totalReviews > 0 ? ($ratingDist[$i] / $totalReviews * 100) : 0;
                                    ?>
                                    <div class="rating-bar-fill" style="width: <?= $percentage ?>%"></div>
                                </div>
                                <span class="ml-2" style="width: 30px;"><?= $ratingDist[$i] ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <!-- Info Harga -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-tag"></i> Informasi Harga</h6>
                    </div>
                    <div class="card-body">
                        <h3 class="text-success mb-3">
                            <?= formatRupiah($penjoki['harga_per_jam']) ?><small>/jam</small>
                        </h3>
                        <p class="small text-muted mb-3">
                            Harga dapat bervariasi tergantung tingkat kesulitan dan estimasi waktu pengerjaan
                        </p>
                        <a href="/sistem-joki/login.php" class="btn btn-success btn-block btn-lg">
                            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                        </a>
                        <p class="text-center text-muted small mt-3 mb-0">
                            Login terlebih dahulu untuk memesan
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Sistem Penjoki. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>