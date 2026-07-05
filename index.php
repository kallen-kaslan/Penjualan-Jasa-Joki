<?php
/**
 * Landing Page / Home — Dark Gaming Theme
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
define('APP_NAME', 'Karen Gaming');
define('ADMIN_WHATSAPP', '+62 812-1799-9262');

$pageTitle = 'Home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — <?= APP_NAME ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --navy-900: #0a0e1a;
            --navy-800: #0d1226;
            --navy-700: #111827;
            --navy-600: #1a2238;
            --accent:   #4f7fff;
            --accent-2: #7c5cfc;
            --accent-g: linear-gradient(135deg, #4f7fff 0%, #7c5cfc 100%);
            --text-1:   #f1f5f9;
            --text-2:   #94a3b8;
            --border:   rgba(255,255,255,0.06);
            --glass:    rgba(255,255,255,0.03);
            --glass-2:  rgba(255,255,255,0.06);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy-900);
            color: var(--text-1);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Oxanium', sans-serif;
            font-weight: 700;
        }

        /* ─── NAVBAR ─── */
        .navbar {
            background: rgba(10,14,26,0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        .navbar-brand { font-size: 1.5rem; color: #fff !important; }
        .nav-link { color: var(--text-2) !important; font-weight: 500; font-size: 0.95rem; margin: 0 10px; transition: color 0.3s; }
        .nav-link:hover { color: var(--accent) !important; }
        .btn-nav { background: var(--accent-g); color: #fff; border-radius: 8px; padding: 8px 20px; font-weight: 600; border: none; transition: transform 0.3s, box-shadow 0.3s; }
        .btn-nav:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79,127,255,0.4); color: #fff; }

        /* ─── HERO SECTION ─── */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 80px;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 80% 20%, rgba(79,127,255,0.15) 0%, transparent 40%),
                        radial-gradient(circle at 20% 80%, rgba(124,92,252,0.15) 0%, transparent 40%);
            z-index: 1;
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-badge {
            display: inline-block;
            background: var(--glass-2);
            border: 1px solid var(--border);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--accent);
            font-weight: 600;
            margin-bottom: 24px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .hero-title {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            background: linear-gradient(to right, #fff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle { font-size: 1.2rem; color: var(--text-2); margin-bottom: 40px; max-width: 500px; line-height: 1.6; }
        
        .btn-glow {
            background: var(--accent-g);
            color: #fff;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s;
            position: relative;
            z-index: 1;
        }
        .btn-glow::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: var(--accent-g); border-radius: 12px; z-index: -1;
            filter: blur(15px); opacity: 0.6; transition: opacity 0.3s;
        }
        .btn-glow:hover { transform: translateY(-3px); color: #fff; }
        .btn-glow:hover::before { opacity: 0.9; }

        .btn-outline-glow {
            background: transparent;
            color: var(--text-1);
            border: 1px solid var(--border);
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s;
        }
        .btn-outline-glow:hover { background: var(--glass-2); color: #fff; border-color: rgba(255,255,255,0.2); }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 60px; border-top: 1px solid var(--border); padding-top: 40px; }
        .stat-item h3 { font-size: 2rem; margin-bottom: 4px; color: #fff; }
        .stat-item p { color: var(--text-2); font-size: 0.9rem; margin: 0; text-transform: uppercase; letter-spacing: 0.05em; }

        /* ─── SECTIONS ─── */
        section { padding: 100px 0; position: relative; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 2.5rem; color: #fff; margin-bottom: 16px; }
        .section-header p { color: var(--text-2); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }

        /* ─── CARDS ─── */
        .glass-card {
            background: var(--navy-800);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }
        .glass-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px;
            background: var(--accent-g); opacity: 0; transition: opacity 0.3s;
        }
        .glass-card:hover { transform: translateY(-10px); background: var(--navy-700); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .glass-card:hover::before { opacity: 1; }
        
        .card-icon {
            width: 64px; height: 64px; border-radius: 16px;
            background: rgba(79,127,255,0.1); color: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin-bottom: 24px; transition: transform 0.3s;
        }
        .glass-card:hover .card-icon { transform: scale(1.1); background: var(--accent-g); color: #fff; }
        .glass-card h4 { font-size: 1.25rem; color: #fff; margin-bottom: 12px; }
        .glass-card p { color: var(--text-2); font-size: 0.95rem; line-height: 1.6; margin: 0; }

        /* ─── HOW IT WORKS ─── */
        .step-item { text-align: center; position: relative; margin-bottom: 40px; }
        .step-number {
            width: 80px; height: 80px; border-radius: 50%;
            background: var(--navy-800); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; font-weight: 800; font-family: 'Oxanium', sans-serif;
            color: var(--accent); margin: 0 auto 20px;
            position: relative; z-index: 2;
        }
        .step-item:hover .step-number { background: var(--accent-g); color: #fff; border-color: transparent; }
        .step-item h4 { color: #fff; margin-bottom: 12px; }
        .step-item p { color: var(--text-2); font-size: 0.95rem; }

        /* ─── GAMES ─── */
        .game-card {
            background: var(--navy-800); border: 1px solid var(--border);
            border-radius: 16px; padding: 30px 20px; text-align: center;
            transition: all 0.3s; cursor: pointer;
        }
        .game-card:hover { border-color: var(--accent); background: var(--navy-700); }
        .game-card i { font-size: 3rem; margin-bottom: 16px; display: block; }

        /* ─── FOOTER ─── */
        footer { background: #050811; padding: 80px 0 30px; border-top: 1px solid var(--border); }
        .footer-brand { font-size: 1.8rem; color: #fff; margin-bottom: 20px; }
        .footer-desc { color: var(--text-2); line-height: 1.6; margin-bottom: 24px; font-size: 0.95rem; }
        .social-links a {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 10px; background: var(--glass-2);
            color: #fff; margin-right: 10px; transition: all 0.3s; text-decoration: none;
        }
        .social-links a:hover { background: var(--accent-g); transform: translateY(-3px); }
        .footer-heading { color: #fff; font-size: 1.1rem; margin-bottom: 24px; }
        .footer-links { list-style: none; padding: 0; margin: 0; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { color: var(--text-2); text-decoration: none; transition: color 0.3s; }
        .footer-links a:hover { color: var(--accent); }
        .copyright { text-align: center; border-top: 1px solid var(--border); padding-top: 30px; margin-top: 60px; color: var(--text-3); font-size: 0.9rem; }

        /* Utilities */
        .bg-darker { background: #080b14; }
        
        @media (max-width: 991px) {
            .hero-title { font-size: 3rem; }
            .hero-section { text-align: center; }
            .hero-subtitle { margin: 0 auto 40px; }
            .hero-content { display: flex; flex-direction: column; align-items: center; }
            .stats-grid { gap: 10px; }
            .stat-item h3 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand brand-font" href="#"><i class="fas fa-gamepad text-primary"></i> <?= APP_NAME ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#games">Games</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how">Cara Kerja</a></li>
                </ul>
                <div class="d-flex gap-3">
                    <a href="login.php" class="nav-link d-flex align-items-center">Log In</a>
                    <a href="register.php" class="btn-nav text-decoration-none">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero-section">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <div class="hero-badge"><i class="fas fa-bolt text-warning me-2"></i> Peringkat #1 Joki Platform</div>
                    <h1 class="hero-title">Dominasi Rank Tanpa Batas</h1>
                    <p class="hero-subtitle">Platform joki esport premium. Amankan akunmu, tingkatkan rankmu, dan main dengan bangga bersama tim profesional kami.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="login.php" class="btn-glow"><i class="fas fa-rocket"></i> Pesan Sekarang</a>
                        <a href="#how" class="btn-outline-glow"><i class="fas fa-play"></i> Cara Kerja</a>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h3>5000+</h3>
                            <p>Order Selesai</p>
                        </div>
                        <div class="stat-item">
                            <h3>120+</h3>
                            <p>Pro Booster</p>
                        </div>
                        <div class="stat-item">
                            <h3>4.9/5</h3>
                            <p>Rating User</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block position-relative z-2">
                    <!-- Placeholder for 3D character or game art -->
                    <div style="width: 100%; height: 500px; background: var(--glass-2); border: 1px solid var(--border); border-radius: 24px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-trophy text-muted" style="font-size: 10rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="bg-darker">
        <div class="container">
            <div class="section-header">
                <h2>Layanan Premium Untuk Gamers</h2>
                <p>Kami memastikan pengalaman joki yang aman, cepat, dan transparan tanpa khawatir akun Anda kenapa-kenapa.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
                        <h4>Keamanan Akun 100%</h4>
                        <p>Menggunakan sistem enkripsi dan VPN privat saat proses joki untuk memastikan akun Anda bebas dari banned.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-bolt"></i></div>
                        <h4>Proses Kilat</h4>
                        <p>Order langsung dikerjakan setelah pembayaran diverifikasi. Pantau progress pengerjaan secara real-time di dashboard.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-user-ninja"></i></div>
                        <h4>Booster Profesional</h4>
                        <p>Penjoki kami adalah pemain dengan rank tertinggi (Radiant, Mythical Glory, dll) yang sudah lulus seleksi ketat.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-qrcode"></i></div>
                        <h4>QRIS & Pembayaran Mudah</h4>
                        <p>Mendukung pembayaran otomatis dengan QRIS. Verifikasi instan dalam hitungan detik tanpa perlu upload struk.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-comments"></i></div>
                        <h4>Sistem Komplain & Chat</h4>
                        <p>Ada kendala? Hubungi admin secara langsung melalui tiket komplain real-time di dalam dashboard Anda.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card">
                        <div class="card-icon"><i class="fas fa-redo"></i></div>
                        <h4>Repeat Order 1-Klik</h4>
                        <p>Puas dengan hasilnya? Ulangi order dengan booster yang sama hanya dengan satu klik dari riwayat pesanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Games -->
    <section id="games">
        <div class="container">
            <div class="section-header">
                <h2>Game Yang Didukung</h2>
                <p>Pilih game favoritmu dan biarkan pro booster kami yang menyelesaikan misinya.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php 
                $games = [
                    ['Mobile Legends', 'fa-mobile-alt', '#0ea5e9'],
                    ['Valorant', 'fa-crosshairs', '#ef4444'],
                    ['PUBG Mobile', 'fa-parachute-box', '#f59e0b'],
                    ['Dota 2', 'fa-dragon', '#dc2626'],
                    ['Free Fire', 'fa-fire', '#f97316'],
                    ['Genshin Impact', 'fa-star', '#8b5cf6'],
                ];
                foreach ($games as $g): 
                ?>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="game-card">
                        <i class="fas <?= $g[1] ?>" style="color: <?= $g[2] ?>"></i>
                        <h6 class="mb-0 font-weight-bold text-white"><?= $g[0] ?></h6>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how" class="bg-darker">
        <div class="container">
            <div class="section-header">
                <h2>Bagaimana Cara Memesan?</h2>
                <p>Alur pemesanan yang simpel, transparan, dan dapat dipantau.</p>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h4>Buat Pesanan</h4>
                        <p>Pilih booster, game, dan tuliskan target rank/misi yang diinginkan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h4>Diskusi & Harga</h4>
                        <p>Admin akan memberikan penawaran harga. Setujui dan lakukan pembayaran QRIS.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h4>Proses Joki</h4>
                        <p>Booster mulai bekerja. Anda bisa melihat status progress secara real-time.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h4>Selesai</h4>
                        <p>Terima hasil screenshot, beri rating untuk booster, dan klaim selesai.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h3 class="footer-brand brand-font"><i class="fas fa-gamepad text-primary"></i> <?= APP_NAME ?></h3>
                    <p class="footer-desc">Kami adalah platform penyedia layanan joki game terbesar yang mempertemukan pemain kasual dengan pro player untuk meraih rank impian dengan mudah dan aman.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-discord"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-2 col-md-4">
                    <h5 class="footer-heading">Platform</h5>
                    <ul class="footer-links">
                        <li><a href="#features">Keunggulan</a></li>
                        <li><a href="#games">List Game</a></li>
                        <li><a href="#how">Cara Order</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-heading">Member</h5>
                    <ul class="footer-links">
                        <li><a href="login.php">Login Area</a></li>
                        <li><a href="register.php">Buat Akun</a></li>
                        <li><a href="#">Lupa Password</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-heading">Bantuan</h5>
                    <ul class="footer-links">
                        <li><a href="#">WhatsApp Admin</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved. System developed with passion for gamers.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar background blur on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 14, 26, 0.95)';
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.5)';
            } else {
                navbar.style.background = 'rgba(10, 14, 26, 0.8)';
                navbar.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>