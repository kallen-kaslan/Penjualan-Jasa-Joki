<?php
/**
 * Register Page - Modern Design
 * Bootstrap 5 with step-by-step registration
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
    <title>Daftar - Sistem Penjoki</title>
    
    <?= csrfMeta() ?>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow-x: hidden;
        }
        
        /* Particles Background */
        .particles-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            animation: float-particles 20s infinite;
        }
        
        @keyframes float-particles {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
                opacity: 0;
            }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% {
                transform: translate(var(--tx), var(--ty)) rotate(360deg);
                opacity: 0;
            }
        }
        
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            padding: 3rem 1rem;
        }
        
        .register-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1100px;
            width: 100%;
            animation: slideIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .register-card .row {
            min-height: 100%;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(100px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .register-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 3rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
        }
        
        .register-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: rotate 10s linear infinite;
        }
        
        .register-left::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
            animation: rotate 15s linear infinite reverse;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .register-left-content {
            position: relative;
            z-index: 1;
        }
        
        .register-icon {
            font-size: 4rem;
            text-align: center;
            margin-bottom: 2rem;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .register-title-left {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .register-subtitle-left {
            text-align: center;
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 3rem;
        }
        
        .benefits-list {
            list-style: none;
            padding: 0;
        }
        
        .benefits-list li {
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .benefits-list li:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(10px);
        }
        
        .benefits-list i {
            font-size: 2rem;
            margin-right: 1rem;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
        }
        
        .register-right {
            padding: 4rem 3rem;
        }
        
        .register-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .register-subtitle {
            color: #666;
            margin-bottom: 2rem;
        }
        
        .form-floating {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-floating > .form-control {
            border-radius: 15px;
            border: 2px solid #e0e0e0;
            padding: 1rem 3rem 1rem 1.2rem;
            height: 60px;
            transition: all 0.3s ease;
        }
        
        .form-floating > .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }
        
        .form-floating > label {
            padding: 1rem 1.2rem;
            color: #999;
        }
        
        .form-icon {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1.2rem;
            z-index: 10;
            pointer-events: none;
        }
        
        .strength-meter {
            height: 5px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 0.5rem;
        }
        
        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 10px;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 15px;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-register::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-register:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 2rem 0;
            color: #999;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .divider span {
            padding: 0 1rem;
            font-weight: 500;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #999;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        @media (max-width: 768px) {
            .register-left {
                padding: 2rem 1.5rem;
            }
            
            .register-right {
                padding: 2rem 1.5rem;
            }
            
            .register-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Particles Background -->
    <div class="particles-bg">
        <div class="particle" style="width: 100px; height: 100px; left: 10%; --tx: 50px; --ty: -800px;"></div>
        <div class="particle" style="width: 60px; height: 60px; left: 30%; --tx: -30px; --ty: -900px; animation-delay: 2s;"></div>
        <div class="particle" style="width: 80px; height: 80px; left: 50%; --tx: 40px; --ty: -850px; animation-delay: 4s;"></div>
        <div class="particle" style="width: 70px; height: 70px; left: 70%; --tx: -50px; --ty: -920px; animation-delay: 1s;"></div>
        <div class="particle" style="width: 90px; height: 90px; left: 85%; --tx: 20px; --ty: -880px; animation-delay: 3s;"></div>
    </div>
    
    <div class="register-container">
        <div class="register-card">
            <div class="row g-0">
                <!-- Left Side - Benefits -->
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="register-left">
                        <div class="register-left-content">
                            <div class="register-icon">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <h2 class="register-title-left">Bergabung Sekarang!</h2>
                            <p class="register-subtitle-left">Raih rank impianmu bersama kami</p>
                            
                            <ul class="benefits-list">
                                <li>
                                    <i class="bi bi-check-circle"></i>
                                    <div>
                                        <strong>Gratis Selamanya</strong>
                                        <p class="mb-0 small opacity-75">Tanpa biaya pendaftaran</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="bi bi-shield-check"></i>
                                    <div>
                                        <strong>Akun Aman</strong>
                                        <p class="mb-0 small opacity-75">Data terenkripsi</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="bi bi-gift"></i>
                                    <div>
                                        <strong>Bonus Cashback</strong>
                                        <p class="mb-0 small opacity-75">Untuk member baru</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="bi bi-headset"></i>
                                    <div>
                                        <strong>Support 24/7</strong>
                                        <p class="mb-0 small opacity-75">Siap membantu kapan saja</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Register Form -->
                <div class="col-lg-7">
                    <div class="register-right">
                        <!-- Mobile Icon -->
                        <div class="text-center d-lg-none mb-4">
                            <i class="bi bi-trophy" style="font-size: 3rem; color: #667eea;"></i>
                            <h3 style="color: #667eea; font-weight: 700;">Sistem Penjoki</h3>
                        </div>
                        
                        <h2 class="register-title">Buat Akun Baru 🚀</h2>
                        <p class="register-subtitle">Isi data diri Anda untuk mendaftar</p>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <div><?= clean($error) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="registerForm">
                            <?= csrfField() ?>
                            
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" 
                                       placeholder="Username" value="<?= $_POST['username'] ?? '' ?>" required>
                                <label for="username">Username</label>
                                <i class="bi bi-person form-icon"></i>
                            </div>
                            
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="Email" value="<?= $_POST['email'] ?? '' ?>" required>
                                <label for="email">Email</label>
                                <i class="bi bi-envelope form-icon"></i>
                            </div>
                            
                            <div class="form-floating">
                                <input type="text" class="form-control" id="no_wa" name="no_wa" 
                                       placeholder="WhatsApp" value="<?= $_POST['no_wa'] ?? '' ?>">
                                <label for="no_wa">No. WhatsApp (Opsional)</label>
                                <i class="bi bi-whatsapp form-icon"></i>
                            </div>
                            
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Password" required>
                                <label for="password">Password</label>
                                <i class="bi bi-lock form-icon"></i>
                                <div class="strength-meter">
                                    <div class="strength-meter-fill" id="strengthMeter"></div>
                                </div>
                            </div>
                            
                            <div class="form-floating">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                       placeholder="Konfirmasi Password" required>
                                <label for="confirm_password">Konfirmasi Password</label>
                                <i class="bi bi-shield-check form-icon"></i>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label small" for="terms">
                                    Saya setuju dengan <a href="#" style="color: #667eea;">Syarat & Ketentuan</a> dan 
                                    <a href="#" style="color: #667eea;">Kebijakan Privasi</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-register">
                                <i class="bi bi-person-plus me-2"></i>
                                Daftar Sekarang
                            </button>
                        </form>
                        
                        <div class="divider">
                            <span>atau</span>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Sudah punya akun?</p>
                            <a href="/sistem-joki/login.php" class="btn btn-outline-primary rounded-pill px-4 mt-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login di sini
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="/sistem-joki/index.php" class="text-decoration-none" style="color: #667eea;">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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
                strengthMeter.style.background = '#dc3545';
            } else if (strength < 75) {
                strengthMeter.style.background = '#ffc107';
            } else {
                strengthMeter.style.background = '#28a745';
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
        
        // Form field animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
        
        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>