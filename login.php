<?php
/**
 * Login Page — Dark Gaming Theme
 */
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/functions.php';
require_once __DIR__ . '/lib/csrf.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    $role = getRole();
    redirect($role === 'admin' ? '/sistem-joki/admin/index.php' : '/sistem-joki/user/index.php');
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi';
    } else {
        $result = login($username, $password);
        
        if ($result['success']) {
            $redirectUrl = $result['role'] === 'admin' ? '/sistem-joki/admin/index.php' : '/sistem-joki/user/index.php';
            redirect($redirectUrl, 'Login berhasil! Selamat datang ' . $username, 'success');
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Karen Gaming</title>
    <?= csrfMeta() ?>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --navy-900: #0a0e1a;
            --navy-800: #0d1226;
            --navy-700: #111827;
            --navy-600: #1a2238;
            --accent:   #4f7fff;
            --accent-g: linear-gradient(135deg, #4f7fff 0%, #7c5cfc 100%);
            --text-1:   #f1f5f9;
            --text-2:   #94a3b8;
            --border:   rgba(255,255,255,0.08);
            --glass:    rgba(13, 18, 38, 0.7);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy-900);
            color: var(--text-1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Ambient Background Glow (Aurora + Noise) */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.04;
            z-index: 0;
            pointer-events: none;
        }

        /* Cosmic Deep Background */
        .cosmic-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            overflow: hidden;
            z-index: 0;
            background: #030712; /* Very deep blue/black */
        }

        /* Layered Aurora Waves */
        .aurora-wave {
            position: absolute;
            width: 150vw;
            height: 150vh;
            background: conic-gradient(from 180deg at 50% 50%, rgba(79, 127, 255, 0.15) 0deg, rgba(124, 92, 252, 0.2) 120deg, rgba(6, 182, 212, 0.15) 240deg, rgba(79, 127, 255, 0.15) 360deg);
            filter: blur(100px);
            opacity: 0.8;
            border-radius: 50%;
            animation: rotateWave 30s linear infinite;
            top: -25vh;
            left: -25vw;
        }

        .aurora-wave-2 {
            position: absolute;
            width: 120vw;
            height: 120vh;
            background: radial-gradient(ellipse at center, rgba(124, 92, 252, 0.25) 0%, rgba(6, 182, 212, 0) 60%);
            filter: blur(80px);
            animation: rotateWaveReverse 40s linear infinite;
            top: 10vh;
            left: 10vw;
        }
        
        .aurora-wave-3 {
            position: absolute;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(ellipse at center, rgba(79, 127, 255, 0.25) 0%, rgba(0, 0, 0, 0) 70%);
            filter: blur(60px);
            bottom: -20vh;
            right: -10vw;
            animation: floatWave 25s ease-in-out infinite alternate;
        }

        @keyframes rotateWave {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.1); }
            100% { transform: rotate(360deg) scale(1); }
        }

        @keyframes rotateWaveReverse {
            0% { transform: rotate(360deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
            100% { transform: rotate(0deg) scale(1); }
        }

        @keyframes floatWave {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-10vw, -10vh) scale(1.2); }
        }

        /* Floating Cosmic Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.02);
            box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05), 0 0 30px rgba(124, 92, 252, 0.15);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            animation: floatOrb 15s ease-in-out infinite alternate;
            z-index: 1;
        }
        .orb-1 { width: 140px; height: 140px; top: 15%; left: 8%; animation-delay: 0s; }
        .orb-2 { width: 90px; height: 90px; bottom: 20%; right: 12%; animation-delay: -5s; box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05), 0 0 30px rgba(6, 182, 212, 0.15); }
        .orb-3 { width: 50px; height: 50px; top: 35%; right: 22%; animation-delay: -10s; box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.05), 0 0 20px rgba(79, 127, 255, 0.2); }
        .orb-4 { width: 60px; height: 60px; bottom: 15%; left: 20%; animation-delay: -7s; box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.05), 0 0 20px rgba(124, 92, 252, 0.2); }
        
        @keyframes floatOrb {
            0% { transform: translateY(0) translateX(0) rotate(0deg); }
            100% { transform: translateY(-40px) translateX(20px) rotate(10deg); }
        }

        /* tsParticles Container */
        #tsparticles {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: 1;
            pointer-events: none;
        }

        .auth-container {
            width: 100%;
            max-width: 420px;
            z-index: 10;
            padding: 20px;
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .auth-brand {
            font-family: 'Oxanium', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
            color: #fff;
        }
        .auth-brand i { color: var(--accent); }
        .auth-subtitle {
            text-align: center;
            color: var(--text-2);
            font-size: 0.95rem;
            margin-bottom: 32px;
        }

        /* Forms */
        .form-label {
            color: var(--text-2);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .input-group-text {
            background: var(--navy-700);
            border: 1px solid var(--border);
            border-right: none;
            color: var(--text-2);
        }
        .form-control {
            background: var(--navy-700);
            border: 1px solid var(--border);
            border-left: none;
            color: #fff;
            padding: 12px 16px 12px 0;
        }
        .form-control:focus {
            background: var(--navy-700);
            color: #fff;
            box-shadow: none;
            border-color: var(--border);
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(79,127,255,0.2);
            border-radius: 8px;
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: var(--accent);
        }
        
        /* Buttons */
        .btn-glow {
            width: 100%;
            background: var(--accent-g);
            color: #fff;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            transition: all 0.3s;
            position: relative;
            z-index: 1;
            margin-top: 10px;
        }
        .btn-glow::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: var(--accent-g); border-radius: 12px; z-index: -1;
            filter: blur(12px); opacity: 0; transition: opacity 0.3s;
        }
        .btn-glow:hover { transform: translateY(-2px); color: #fff; }
        .btn-glow:hover::before { opacity: 0.8; }

        .auth-links { margin-top: 24px; text-align: center; font-size: 0.9rem; color: var(--text-2); }
        .auth-links a { color: var(--accent); text-decoration: none; font-weight: 500; transition: color 0.3s; }
        .auth-links a:hover { color: #fff; }

        .alert {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            font-size: 0.9rem;
            border-radius: 8px;
            padding: 12px;
            display: flex; gap: 10px; align-items: center;
        }
    </style>
</head>
<body>
    
    <!-- Cosmic Background -->
    <div class="cosmic-bg">
        <div class="aurora-wave"></div>
        <div class="aurora-wave-2"></div>
        <div class="aurora-wave-3"></div>
    </div>
    
    <!-- Floating Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="orb orb-4"></div>
    
    <!-- Particles -->
    <div id="tsparticles"></div>

    <div class="auth-container">
        <!-- Flash Message from Session (if redirected with error/success) -->
        <?php if(isset($_SESSION['flash_message'])): ?>
            <div class="alert mb-4" style="<?= $_SESSION['flash_type'] === 'success' ? 'background: rgba(34,197,94,0.1); border-color: rgba(34,197,94,0.2); color: #4ade80;' : '' ?>">
                <i class="fas <?= $_SESSION['flash_type'] === 'success' ? 'fa-check-circle' : 'fa-info-circle' ?>"></i>
                <?= clean($_SESSION['flash_message']) ?>
            </div>
            <?php unset($_SESSION['flash_message']); unset($_SESSION['flash_type']); ?>
        <?php endif; ?>

        <div class="glass-card">
            <div class="text-center mb-4">
                <a href="index.php" style="text-decoration:none;">
                    <div class="auth-brand"><i class="fas fa-gamepad"></i> Karen Gaming</div>
                </a>
                <div class="auth-subtitle">Login untuk mengakses dashboard</div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert mb-4">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><?= clean($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrfField() ?>
                
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" name="username" placeholder="Masukkan username" required value="<?= clean($_POST['username'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Password</label>
                        <a href="#" class="auth-links m-0" style="font-size: 0.8rem;">Lupa password?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-glow">
                    Log In <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="auth-links">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- tsParticles Setup -->
    <script src="https://cdn.jsdelivr.net/npm/tsparticles-engine@2.11.1/tsparticles.engine.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tsparticles-basic@2.11.1/tsparticles.basic.min.js"></script>
    <script>
        (async () => {
            await loadBasic(tsParticles);
            
            await tsParticles.load("tsparticles", {
                fpsLimit: 60,
                particles: {
                    number: {
                        value: 80, // Bintang/constellations lebih rapat
                        density: { enable: true, area: 1000 }
                    },
                    color: {
                        value: ["#ffffff", "#4f7fff", "#06b6d4", "#7c5cfc"]
                    },
                    shape: { type: "circle" },
                    opacity: {
                        value: { min: 0.1, max: 0.8 },
                        random: true,
                        animation: { enable: true, speed: 1, sync: false }
                    },
                    size: {
                        value: { min: 1, max: 2.5 },
                        random: true
                    },
                    links: {
                        enable: true,
                        distance: 120,
                        color: "#4f7fff",
                        opacity: 0.15,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 0.3, // Sangat pelan
                        direction: "none",
                        random: true,
                        straight: false,
                        outModes: { default: "out" }
                    }
                },
                interactivity: {
                    detectsOn: "canvas",
                    events: {
                        onHover: { enable: true, mode: "grab" }
                    },
                    modes: {
                        grab: { distance: 150, links: { opacity: 0.4 } }
                    }
                },
                detectRetina: true
            });
        })();
    </script>
</body>
</html>