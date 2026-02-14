<?php
/**
 * Login Page - Modern Design
 * Bootstrap 5 with glassmorphism & animations
 */

session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/functions.php';
require_once __DIR__ . '/lib/csrf.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    $role = getRole();
    redirect($role === 'admin' ? '/admin/index.php' : '/user/index.php');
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
    <title>Login - Jasa Joki</title>
    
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
        
        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .bg-animation span {
            position: absolute;
            display: block;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.1);
            animation: float 15s infinite;
            border-radius: 50%;
        }
        
        .bg-animation span:nth-child(1) {
            left: 10%;
            animation-duration: 12s;
            animation-delay: 0s;
            width: 80px;
            height: 80px;
        }
        
        .bg-animation span:nth-child(2) {
            left: 20%;
            animation-duration: 10s;
            animation-delay: 2s;
            width: 40px;
            height: 40px;
        }
        
        .bg-animation span:nth-child(3) {
            left: 40%;
            animation-duration: 14s;
            animation-delay: 4s;
            width: 60px;
            height: 60px;
        }
        
        .bg-animation span:nth-child(4) {
            left: 60%;
            animation-duration: 11s;
            animation-delay: 1s;
            width: 50px;
            height: 50px;
        }
        
        .bg-animation span:nth-child(5) {
            left: 80%;
            animation-duration: 13s;
            animation-delay: 3s;
            width: 70px;
            height: 70px;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            padding: 2rem 1rem;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }
        .login-card .row {
            min-height: 100%;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-left {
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
        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }
        
        .login-left-content {
            position: relative;
            z-index: 1;
        }
        
        .brand-logo {
            font-size: 3rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .brand-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            padding: 0.8rem 0;
            display: flex;
            align-items: center;
            font-size: 1rem;
        }
        
        .feature-list i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .login-right {
            padding: 4rem 3rem;
        }
        
        .login-title {
            font-size: 2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .login-subtitle {
            color: #666;
            margin-bottom: 2.5rem;
        }
        
        .form-floating {
            margin-bottom: 1.5rem;
        }
        
        .form-floating > .form-control {
            border-radius: 15px;
            border: 2px solid #e0e0e0;
            padding: 1rem 1.2rem;
            height: 60px;
            transition: all 0.3s ease;
        }
        
        .form-floating > .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        }
        
        .form-floating > label {
            padding: 1rem 1.2rem;
            color: #999;
        }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e0e0e0;
            border-right: none;
            border-radius: 15px 0 0 15px;
            color: #667eea;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 15px 15px 0;
        }
        
        .btn-login {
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
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .btn-login:active {
            transform: translateY(-1px);
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 2rem 0;
            color: #999;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .divider span {
            padding: 0 1rem;
            font-size: 0.9rem;
        }
        
        .demo-credentials {
            background: linear-gradient(135deg, #fff5e6 0%, #ffe8cc 100%);
            border-left: 4px solid #ff9800;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1.5rem;
        }
        
        .demo-credentials strong {
            color: #e65100;
        }
        
        .demo-credentials code {
            background: rgba(255, 152, 0, 0.1);
            padding: 2px 8px;
            border-radius: 5px;
            color: #e65100;
            font-weight: 600;
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        @media (max-width: 768px) {
            .login-left {
                padding: 2rem 1.5rem;
            }
            
            .login-right {
                padding: 2rem 1.5rem;
            }
            
            .brand-title {
                font-size: 2rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="row g-0 align-items-stretch">
                <!-- Left Side - Branding -->
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-left">
                        <div class="login-left-content">
                            <div class="brand-logo">
                                <i class="bi bi-controller"></i>
                            </div>
                            <h1 class="brand-title">Karen Gaming</h1>
                            <p class="brand-subtitle">Platform Jasa Joki Game Terpercaya</p>
                            
                            <ul class="feature-list mt-4">
                                <li>
                                    <i class="bi bi-shield-check"></i>
                                    <span>100% Aman & Terpercaya</span>
                                </li>
                                <li>
                                    <i class="bi bi-lightning-charge"></i>
                                    <span>Proses Cepat & Efisien</span>
                                </li>
                                <li>
                                    <i class="bi bi-people"></i>
                                    <span>Penjoki Profesional</span>
                                </li>
                                <li>
                                    <i class="bi bi-star"></i>
                                    <span>Rating 4.8/5 dari 5000+ User</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Right Side - Login Form -->
                <div class="col-lg-7">
                    <div class="login-right">
                        <!-- Mobile Logo -->
                        <div class="text-center d-lg-none mb-4">
                            <i class="bi bi-controller" style="font-size: 3rem; color: #667eea;"></i>
                            <h2 class="brand-title" style="color: #667eea; font-size: 1.8rem;">Sistem Penjoki</h2>
                        </div>
                        
                        <h2 class="login-title">Selamat Datang! 👋</h2>
                        <p class="login-subtitle">Silakan login untuk melanjutkan</p>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= clean($error) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php displayFlash(); ?>
                        
                        <form method="POST" action="">
                            <?= csrfField() ?>
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="username" name="username" 
                                       placeholder="Username atau Email" required autofocus>
                                <label for="username">
                                    <i class="bi bi-person me-2"></i>Username atau Email
                                </label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Password" required>
                                <label for="password">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                                <a href="#" class="text-decoration-none" style="color: #667eea;">Lupa password?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-login">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login Sekarang
                            </button>
                        </form>
                        
                        <div class="divider">
                            <span>atau</span>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Belum punya akun?</p>
                            <a href="/sistem-joki/register.php" class="btn btn-outline-primary rounded-pill px-4 mt-2">
                                <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                        
                        <!-- Demo Credentials -->
                        <!-- <div class="demo-credentials">
                            <strong><i class="bi bi-info-circle me-2"></i>Akun Demo:</strong><br>
                            <small>
                                Admin: <code>admin</code> / <code>admin123</code><br>
                                User: <code>johndoe</code> / <code>user123</code>
                            </small>
                        </div> -->
                        
                        <div class="back-link">
                            <a href="/sistem-joki/index.php">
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
        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Password toggle
        const passwordInput = document.getElementById('password');
        const togglePassword = document.createElement('i');
        togglePassword.className = 'bi bi-eye position-absolute end-0 top-50 translate-middle-y me-3';
        togglePassword.style.cursor = 'pointer';
        togglePassword.style.zIndex = '10';
        
        // Add smooth transitions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>