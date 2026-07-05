<?php
/**
 * Register Page — Dark Gaming Theme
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

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $username = clean($_POST['username'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $no_wa = clean($_POST['no_wa'] ?? '');
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama';
    } else {
        $result = register($username, $email, $password, $no_wa);
        
        if ($result['success']) {
            redirect('/sistem-joki/login.php', $result['message'], 'success');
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
    <title>Register — Karen Gaming</title>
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
            overflow-x: hidden;
            padding: 40px 0;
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
            max-width: 480px;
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
            margin-bottom: 6px;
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

        /* Strength Meter */
        .strength-meter {
            height: 4px;
            background: var(--navy-600);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
        }
        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 4px;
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
        <div class="glass-card">
            <div class="text-center mb-4">
                <a href="index.php" style="text-decoration:none;">
                    <div class="auth-brand"><i class="fas fa-gamepad"></i> Karen Gaming</div>
                </a>
                <div class="auth-subtitle">Buat akun untuk mulai order joki</div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert mb-4">
                    <i class="fas fa-exclamation-triangle mt-1"></i>
                    <div><?= clean($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="registerForm">
                <?= csrfField() ?>
                
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" name="username" placeholder="Masukkan username" required value="<?= clean($_POST['username'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" name="email" placeholder="email@contoh.com" required value="<?= clean($_POST['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. WhatsApp <span class="text-muted text-lowercase" style="font-size:0.7rem;">(Opsional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                        <input type="text" class="form-control" name="no_wa" placeholder="0812xxxx" value="<?= clean($_POST['no_wa'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="strength-meter">
                        <div class="strength-meter-fill" id="strengthMeter"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-glow">
                    Daftar Sekarang <i class="fas fa-user-plus ms-2"></i>
                </button>
            </form>

            <div class="auth-links">
                Sudah punya akun? <a href="login.php">Log In</a>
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

    <script>
        // Password strength meter
        const passwordInput = document.getElementById('password');
        const strengthMeter = document.getElementById('strengthMeter');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.length >= 10) strength += 25;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            
            strengthMeter.style.width = strength + '%';
            
            if (strength < 50) {
                strengthMeter.style.background = '#ef4444'; // danger
            } else if (strength < 75) {
                strengthMeter.style.background = '#f59e0b'; // warning
            } else {
                strengthMeter.style.background = '#22c55e'; // success
            }
        });
        
        // Password match validation
        const confirmPassword = document.getElementById('confirm_password');
        const form = document.getElementById('registerForm');
        
        form.addEventListener('submit', function(e) {
            if (passwordInput.value !== confirmPassword.value) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sama!');
                confirmPassword.focus();
            }
        });
    </script>
</body>
</html>