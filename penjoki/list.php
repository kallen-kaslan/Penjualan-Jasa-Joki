<?php
/**
 * Public - Daftar Penjoki
 * Halaman publik untuk lihat daftar penjoki (tanpa login)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/functions.php';

$pageTitle = 'Daftar Penjoki';

// Get all active penjoki
$penjokiList = fetchAll("
    SELECT * FROM penjoki 
    WHERE status_aktif = 1 
    ORDER BY rating_avg DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Sistem Penjoki</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .penjoki-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        
        .penjoki-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .hero-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="/">
                <i class="fas fa-gamepad"></i> Sistem Penjoki
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="/sistem-joki/penjoki/list.php">Penjoki</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/sistem-joki/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white px-3 ml-2" href="/sistem-joki/register.php">
                            Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- Hero Section -->
        <div class="hero-section text-center">
            <h1 class="display-4 font-weight-bold mb-3">
                <i class="fas fa-users"></i> Penjoki Profesional
            </h1>
            <p class="lead">
                Pilih penjoki terbaik untuk game favorit Anda
            </p>
        </div>
        
        <!-- Penjoki Cards -->
        <div class="row">
            <?php if (empty($penjokiList)): ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada penjoki tersedia</h5>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($penjokiList as $pj): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card penjoki-card">
                            <div class="card-body text-center">
                                <!-- Foto -->
                                <?php if (!empty($pj['foto'])): ?>
                                    <img 
                                        src="/sistem-joki/uploads/foto_penjoki/<?= htmlspecialchars($pj['foto']) ?>"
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
                                <!-- Nama -->
                                <h4 class="card-title mb-2"><?= clean($pj['nama']) ?></h4>
                                
                                <!-- Rating -->
                                <div class="mb-3">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= floor($pj['rating_avg'])): ?>
                                            <i class="fas fa-star text-warning"></i>
                                        <?php elseif ($i - 0.5 <= $pj['rating_avg']): ?>
                                            <i class="fas fa-star-half-alt text-warning"></i>
                                        <?php else: ?>
                                            <i class="far fa-star text-warning"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="ml-1"><?= number_format($pj['rating_avg'], 1) ?>/5</span>
                                </div>
                                
                                <!-- Spesialisasi -->
                                <p class="text-muted mb-2">
                                    <i class="fas fa-gamepad"></i> 
                                    <?= clean($pj['spesialisasi_game']) ?>
                                </p>
                                
                                <!-- Harga -->
                                <h5 class="text-primary mb-3">
                                    <?= formatRupiah($pj['harga_per_jam']) ?><small>/jam</small>
                                </h5>
                                
                                <!-- Deskripsi -->
                                <?php if ($pj['deskripsi']): ?>
                                    <p class="text-muted small mb-3">
                                        <?= substr(clean($pj['deskripsi']), 0, 100) ?>...
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Actions -->
                                <a href="/sistem-joki/penjoki/detail.php?id=<?= $pj['id'] ?>" class="btn btn-outline-info btn-sm mr-2">
                                    <i class="fas fa-info-circle"></i> Detail
                                </a>
                                <a href="/sistem-joki/login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-shopping-cart"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- CTA Section -->
        <div class="card bg-primary text-white text-center my-5">
            <div class="card-body py-5">
                <h3 class="mb-3">Siap Meningkatkan Rank Game Anda?</h3>
                <p class="lead mb-4">Daftar sekarang dan pilih penjoki profesional</p>
                <a href="/sistem-joki/register.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus"></i> Daftar Gratis
                </a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Sistem Penjoki. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>