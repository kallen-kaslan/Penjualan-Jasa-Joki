<?php
/**
 * Authentication & Authorization Library
 * Menangani login, logout, session, dan role-based access
 */

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Cek role user
 */
function getRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user ID
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current username
 */
function getUsername() {
    return $_SESSION['username'] ?? null;
}

/**
 * Proteksi halaman - harus login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu';
        header('Location: /login.php');
        exit;
    }
}

/**
 * Proteksi role - hanya admin
 */
function requireAdmin() {
    requireLogin();
    if (getRole() !== 'admin') {
        $_SESSION['error'] = 'Akses ditolak. Hanya untuk admin';
        header('Location: /index.php');
        exit;
    }
}

/**
 * Proteksi role - hanya user
 */
function requireUser() {
    requireLogin();
    if (getRole() !== 'user') {
        $_SESSION['error'] = 'Akses ditolak. Hanya untuk user';
        header('Location: /index.php');
        exit;
    }
}

/**
 * Login user
 */
function login($username, $password) {
    $sql = "SELECT id, username, password, email, role, is_active 
            FROM users 
            WHERE username = ? OR email = ?";
    $user = fetchOne($sql, [$username, $username]);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Username atau email tidak ditemukan'];
    }
    
    if (!$user['is_active']) {
        return ['success' => false, 'message' => 'Akun Anda tidak aktif'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Password salah'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    
    // Regenerate session ID untuk keamanan
    session_regenerate_id(true);
    
    // Catat log aktivitas
    if (function_exists('addLog')) {
        addLog($user['id'], $user['role'], 'login', 'Login berhasil: ' . $user['username']);
    }
    
    return [
        'success' => true, 
        'message' => 'Login berhasil',
        'role'    => $user['role']
    ];
}

/**
 * Register user baru
 */
function register($username, $email, $password, $no_wa = null) {
    // Validasi username
    if (strlen($username) < 3) {
        return ['success' => false, 'message' => 'Username minimal 3 karakter'];
    }
    
    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Format email tidak valid'];
    }
    
    // Validasi password
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password minimal 6 karakter'];
    }
    
    // Cek username sudah ada
    $check = fetchOne("SELECT id FROM users WHERE username = ?", [$username]);
    if ($check) {
        return ['success' => false, 'message' => 'Username sudah digunakan'];
    }
    
    // Cek email sudah ada
    $check = fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
    if ($check) {
        return ['success' => false, 'message' => 'Email sudah terdaftar'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    try {
        $sql = "INSERT INTO users (username, email, password, no_wa, role) 
                VALUES (?, ?, ?, ?, 'user')";
        $newId = insert($sql, [$username, $email, $hashedPassword, $no_wa]);
        
        // Catat log aktivitas
        if (function_exists('addLog')) {
            addLog($newId, 'user', 'register', 'Registrasi akun baru: ' . $username);
        }
        
        return ['success' => true, 'message' => 'Registrasi berhasil. Silakan login'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Registrasi gagal: ' . $e->getMessage()];
    }
}

/**
 * Logout user
 */
function logout() {
    $_SESSION = [];
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

/**
 * Get user info by ID
 */
function getUserInfo($user_id) {
    $sql = "SELECT id, username, email, no_wa, role, is_active, created_at 
            FROM users WHERE id = ?";
    return fetchOne($sql, [$user_id]);
}
?>