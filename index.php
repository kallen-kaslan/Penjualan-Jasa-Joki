<?php
/**
 * Landing Page / Home
 * Halaman utama aplikasi - redirect ke dashboard sesuai role
 */

session_start();
require_once __DIR__ . '/lib/auth.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isLoggedIn() && !isset($_GET['view'])) {
    $role = getRole();
    if ($role === 'admin') {
        header('Location: /sistem-joki/admin/index.php');
    } else {
        header('Location: /sistem-joki/user/index.php');
    }
    exit;
}

// Config untuk landing page
define('APP_NAME', 'Sistem Penjoki');
define('ADMIN_WHATSAPP', '+62 812-3456-7890');

$pageTitle = 'Home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #4a6bff;
            --secondary: #6c757d;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
            overflow-x: hidden;
        }
        
        .hero-section {
            min-height: 70vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            padding: 40px 0;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #ff8a00, #e52e71);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradient 3s ease infinite;
            background-size: 200% 200%;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            margin: 0 10px 20px 0;
            font-size: 0.9rem;
        }
        
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            margin: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-primary-hero {
            background: linear-gradient(90deg, #ff8a00, #e52e71);
            color: white;
            box-shadow: 0 10px 20px rgba(229, 46, 113, 0.3);
        }
        
        .btn-outline-hero {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-hero:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            color: white;
        }
        
        .features-section {
            padding: 100px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: #666;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .feature-card {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), #6a11cb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
        }
        
        .feature-card h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .how-it-works {
            padding: 100px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .step-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            position: relative;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .step-number {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #6a11cb);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .testimonials {
            padding: 100px 0;
            background: white;
        }
        
        .testimonial-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin: 20px;
            border-left: 5px solid var(--primary);
        }
        
        .testimonial-text {
            font-style: italic;
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            color: white;
            margin-bottom: 25px;
            font-size: 1.2rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #aaa;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .btn-hero {
                padding: 12px 30px;
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <div class="mb-4">
                        <span class="hero-badge"><i class="bi bi-shield-check"></i> Terpercaya</span>
                        <span class="hero-badge"><i class="bi bi-lightning"></i> Cepat</span>
                        <span class="hero-badge"><i class="bi bi-star"></i> Profesional</span>
                    </div>
                    
                    <h1 class="hero-title">Karen Gaming</h1>
                    <p class="hero-subtitle">
                        Jasa Joki Game Profesional - Naik Rank dengan Cepat & Aman
                    </p>
                    <p class="mb-4">
                        Ribuan pemain telah mempercayakan rank mereka pada kami. 
                        Dapatkan pengalaman gaming terbaik dengan bantuan joki profesional.
                    </p>
                    
                    <div class="mt-5">
                        <a href="login.php" class="btn-hero btn-primary-hero">
                            <i class="bi bi-box-arrow-in-right"></i> Mulai Sekarang
                        </a>
                        <a href="#features" class="btn-hero btn-outline-hero">
                            <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                    
                    <div class="row mt-5 pt-4">
                        <div class="col-md-4 text-center">
                            <h3 class="text-white">5000+</h3>
                            <p class="text-light">Pesanan Selesai</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h3 class="text-white">4.8/5</h3>
                            <p class="text-light">Rating Pengguna</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h3 class="text-white">50+</h3>
                            <p class="text-light">Penjoki Profesional</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <!-- Optional: Add hero image or illustration -->
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Kenapa Memilih <?php echo APP_NAME; ?>?</h2>
                <p>Kami memberikan pengalaman joki terbaik dengan berbagai keunggulan</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Aman & Terpercaya</h4>
                        <p>Keamanan akun Anda prioritas utama. Sistem terenkripsi dan penjoki terverifikasi.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning"></i>
                        </div>
                        <h4>Proses Cepat</h4>
                        <p>Pengerjaan sesuai deadline. Progress dapat dipantau real-time melalui dashboard.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4>Penjoki Profesional</h4>
                        <p>Tim penjoki berpengalaman dengan rating tinggi dan spesialisasi berbagai game.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                        <h4>Harga Terjangkau</h4>
                        <p>Harga kompetitif dengan berbagai pilihan pembayaran (DP atau Lunas).</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h4>Support 24/7</h4>
                        <p>Customer service siap membantu kapan saja via WhatsApp dan chat internal.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <h4>Garansi Kepuasan</h4>
                        <p>Garansi hasil atau uang kembali. Rating sistem untuk kualitas layanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Cara Kerja Sistem</h2>
                <p>Hanya dengan 4 langkah mudah, rank Anda akan naik</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <div class="feature-icon mb-3">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h4>Register/Login</h4>
                        <p>Buat akun atau login ke sistem</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <div class="feature-icon mb-3">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4>Pilih Penjoki</h4>
                        <p>Cari penjoki berdasarkan game dan rating</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <div class="feature-icon mb-3">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <h4>Pesan & Bayar</h4>
                        <p>Isi detail pesanan dan lakukan pembayaran</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <div class="feature-icon mb-3">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h4>Tunggu Hasil</h4>
                        <p>Pantau progress dan terima hasil joki</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="register.php" class="btn-hero btn-primary-hero">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Apa Kata Pelanggan?</h2>
                <p>Testimoni dari pemain yang telah menggunakan layanan kami</p>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "Rank saya naik dari Epic ke Legend dalam 3 hari. Penjoki sangat profesional dan komunikatif. Recommended banget!"
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">R</div>
                            <div>
                                <h6 class="mb-0">Rizki Pratama</h6>
                                <small class="text-muted">Mobile Legends Player</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "Pertama kali pakai jasa joki, takut akun dibobol. Ternyata aman banget! Sekarang sudah rutin order disini."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">S</div>
                            <div>
                                <h6 class="mb-0">Sari Dewi</h6>
                                <small class="text-muted">Valorant Player</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "Support responsif banget, progress bisa dipantau real-time. Hasil sesuai ekspektasi, bakal order lagi nanti."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">A</div>
                            <div>
                                <h6 class="mb-0">Andi Wijaya</h6>
                                <small class="text-muted">PUBG Mobile Player</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Games We Support -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Game yang Didukung</h2>
                <p>Kami mendukung berbagai game populer</p>
            </div>
            
            <div class="row text-center">
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-primary"></i>
                        <h6 class="mt-2">Mobile Legends</h6>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-danger"></i>
                        <h6 class="mt-2">Valorant</h6>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-success"></i>
                        <h6 class="mt-2">Dota 2</h6>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-warning"></i>
                        <h6 class="mt-2">PUBG Mobile</h6>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-info"></i>
                        <h6 class="mt-2">Free Fire</h6>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="bi bi-controller display-6 text-secondary"></i>
                        <h6 class="mt-2">Lainnya</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><?php echo APP_NAME; ?></h5>
                    <p class="text-light">Platform jasa joki game terpercaya dengan penjoki profesional dan sistem yang aman.</p>
                    <div class="mt-3">
                        <a href="#" class="text-light me-3"><i class="bi bi-whatsapp fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-discord fs-5"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Menu</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="penjoki/list.php">Penjoki</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="#">Joki Rank</a></li>
                        <li><a href="#">Joki Classic</a></li>
                        <li><a href="#">Joki Tournament</a></li>
                        <li><a href="#">Coaching</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="bi bi-whatsapp me-2"></i> <?php echo ADMIN_WHATSAPP; ?></li>
                        <li><i class="bi bi-envelope me-2"></i> support@sistempenjoki.com</li>
                        <li><i class="bi bi-clock me-2"></i> Support 24/7</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
                <p class="small">Developed with <i class="bi bi-heart-fill text-danger"></i> for gamers</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);
        
        // Observe feature cards
        document.querySelectorAll('.feature-card, .step-card, .testimonial-card').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>