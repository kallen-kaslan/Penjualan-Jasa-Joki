<?php
/**
 * Database Configuration
 * Koneksi database menggunakan PDO dengan prepared statements
 */

// Set timezone default ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Konstanta database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistem_penjoki');
define('DB_CHARSET', 'utf8mb4');

// Fungsi untuk mendapatkan koneksi database
function getConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            
            // Set timezone MySQL ke Asia/Jakarta
            $pdo->exec("SET time_zone = '+07:00'");
            
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// Fungsi helper untuk query sederhana
function query($sql, $params = []) {
    $pdo = getConnection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Fungsi helper untuk fetch single row
function fetchOne($sql, $params = []) {
    $stmt = query($sql, $params);
    return $stmt->fetch();
}

// Fungsi helper untuk fetch multiple rows
function fetchAll($sql, $params = []) {
    $stmt = query($sql, $params);
    return $stmt->fetchAll();
}

// Fungsi helper untuk insert dan return last insert id
function insert($sql, $params = []) {
    $stmt = query($sql, $params);
    return getConnection()->lastInsertId();
}

// Fungsi helper untuk update/delete dan return affected rows
function execute($sql, $params = []) {
    $stmt = query($sql, $params);
    return $stmt->rowCount();
}
?>