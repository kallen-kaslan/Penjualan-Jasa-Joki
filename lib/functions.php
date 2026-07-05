<?php
/**
 * Global Helper Functions
 * Fungsi-fungsi umum yang digunakan di seluruh aplikasi
 */

/**
 * Sanitize input untuk mencegah XSS
 */
function clean($data) {
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url, $message = null, $type = 'info') {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}

/**
 * Flash message helper
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

/**
 * Display flash message
 */
function displayFlash() {
    $flash = getFlashMessage();
    if ($flash) {
        $alertClass = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        $class = $alertClass[$flash['type']] ?? 'alert-info';
        echo "<div class='alert $class alert-dismissible fade show' role='alert'>";
        echo clean($flash['message']);
        echo "<button type='button' class='close' data-dismiss='alert'>&times;</button>";
        echo "</div>";
    }
}

/**
 * Format rupiah
 */
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Format tanggal Indonesia
 */
function formatTanggal($tanggal, $format = 'd M Y H:i') {
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    
    $timestamp = strtotime($tanggal);
    $formatted = date($format, $timestamp);
    
    // Replace month number with Indonesian name
    foreach ($bulan as $num => $nama) {
        $formatted = str_replace(date('m', $timestamp), $nama, $formatted);
    }
    
    return $formatted;
}

/**
 * Time ago helper
 */
function timeAgo($datetime) {
    // Jika datetime kosong atau null
    if (empty($datetime)) {
        return 'Tidak diketahui';
    }
    
    // Convert datetime string to timestamp
    $timestamp = strtotime($datetime);
    
    // Jika gagal convert, return format tanggal biasa
    if ($timestamp === false) {
        return $datetime;
    }
    
    // Hitung selisih waktu
    $diff = time() - $timestamp;
    
    // Jika waktu di masa depan (negative diff), return "baru saja"
    if ($diff < 0) {
        return 'Baru saja';
    }
    
    // Detik
    if ($diff < 10) {
        return 'Baru saja';
    }
    
    if ($diff < 60) {
        return floor($diff) . ' detik yang lalu';
    }
    
    // Menit
    if ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' menit yang lalu';
    }
    
    // Jam
    if ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam yang lalu';
    }
    
    // Hari
    if ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari yang lalu';
    }
    
    // Minggu
    if ($diff < 2592000) { // 30 hari
        $weeks = floor($diff / 604800);
        return $weeks . ' minggu yang lalu';
    }
    
    // Lebih dari sebulan, tampilkan tanggal
    return formatTanggal($datetime, 'd M Y');
}

/**
 * Upload file helper
 */
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf']) {
    // Cek apakah ada file yang diupload
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'message' => 'Tidak ada file yang diupload'];
    }
    
    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error saat upload file'];
    }
    
    // Validasi ukuran file (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 5MB'];
    }
    
    // Validasi tipe file
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan'];
    }
    
    // Generate unique filename
    $fileName = uniqid() . '_' . time() . '.' . $fileExt;
    $targetPath = $targetDir . '/' . $fileName;
    
    // Buat folder jika belum ada
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $fileName, 'path' => $targetPath];
    }
    
    return ['success' => false, 'message' => 'Gagal mengupload file'];
}

/**
 * Delete file helper
 */
function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

/**
 * Get status badge color
 */
function getStatusBadge($status) {
    $badges = [
        // Order statuses
        'MENUNGGU'        => 'badge-warning',
        'DEAL'            => 'badge-info',
        'PROSES'          => 'badge-primary',
        'SELESAI'         => 'badge-success',
        'BATAL'           => 'badge-danger',
        // Payment QRIS statuses
        'PENDING'         => 'badge-warning',
        'PENDING_CONFIRM' => 'badge-info',
        'PAID'            => 'badge-success',
        'REJECTED'        => 'badge-danger',
        'EXPIRED'         => 'badge-secondary',
        // Complaint statuses
        'OPEN'            => 'badge-danger',
        'PROCESS'         => 'badge-warning',
        'CLOSED'          => 'badge-success',
    ];
    return $badges[$status] ?? 'badge-secondary';
}

/**
 * Pagination helper
 */
function paginate($sql, $params = [], $perPage = 10) {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max(1, $page);
    $offset = ($page - 1) * $perPage;
    
    // Count total
    $countSql = "SELECT COUNT(*) as total FROM ($sql) as count_table";
    $total = fetchOne($countSql, $params)['total'];
    $totalPages = ceil($total / $perPage);
    
    // Get data with limit
    $dataSql = $sql . " LIMIT $offset, $perPage";
    $data = fetchAll($dataSql, $params);
    
    return [
        'data' => $data,
        'current_page' => $page,
        'total_pages' => $totalPages,
        'total_items' => $total,
        'per_page' => $perPage
    ];
}

/**
 * Display pagination links
 */
function displayPagination($pagination) {
    if ($pagination['total_pages'] <= 1) return;
    
    echo '<nav><ul class="pagination justify-content-center">';
    
    // Previous
    if ($pagination['current_page'] > 1) {
        echo '<li class="page-item">';
        echo '<a class="page-link" href="?page=' . ($pagination['current_page'] - 1) . '">Previous</a>';
        echo '</li>';
    }
    
    // Pages
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i === $pagination['current_page'] ? 'active' : '';
        echo '<li class="page-item ' . $active . '">';
        echo '<a class="page-link" href="?page=' . $i . '">' . $i . '</a>';
        echo '</li>';
    }
    
    // Next
    if ($pagination['current_page'] < $pagination['total_pages']) {
        echo '<li class="page-item">';
        echo '<a class="page-link" href="?page=' . ($pagination['current_page'] + 1) . '">Next</a>';
        echo '</li>';
    }
    
    echo '</ul></nav>';
}

/**
 * Create notification
 */
function createNotification($user_id, $pesan, $jenis = 'info') {
    checkTimezone(); // Pastikan timezone sudah di-set
    $sql = "INSERT INTO notifikasi (user_id, pesan, jenis, created_at) VALUES (?, ?, ?, NOW())";
    return insert($sql, [$user_id, $pesan, $jenis]);
}

/**
 * Get unread notification count
 */
function getUnreadNotifCount($user_id) {
    $sql = "SELECT COUNT(*) as count FROM notifikasi WHERE user_id = ? AND is_read = 0";
    $result = fetchOne($sql, [$user_id]);
    return $result['count'] ?? 0;
}

/**
 * Validate Indonesia phone number
 */
function validatePhoneNumber($phone) {
    // Remove all non-numeric characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Check if starts with 08 or 628
    if (preg_match('/^(08|628)/', $phone)) {
        return true;
    }
    
    return false;
}

/**
 * Debug timezone - cek apakah timezone sudah benar
 */
function checkTimezone() {
    // Set default timezone ke Asia/Jakarta
    if (!ini_get('date.timezone')) {
        date_default_timezone_set('Asia/Jakarta');
    }
    return date_default_timezone_get();
}

/**
 * Get current datetime dalam format MySQL
 */
function getCurrentDateTime() {
    checkTimezone();
    return date('Y-m-d H:i:s');
}

/**
 * Get formatted time difference dengan detik yang akurat
 */
function getTimeDifference($datetime) {
    checkTimezone();
    
    $timestamp = strtotime($datetime);
    $now = time();
    $diff = $now - $timestamp;
    
    return [
        'seconds' => $diff,
        'minutes' => floor($diff / 60),
        'hours' => floor($diff / 3600),
        'days' => floor($diff / 86400),
        'timestamp' => $timestamp,
        'now' => $now,
        'datetime' => $datetime
    ];
}

/**
 * Log aktivitas user/admin
 * @param int|null $user_id
 * @param string   $role   'admin'|'user'|'guest'
 * @param string   $action Kategori aksi (login, register, create_order, dll)
 * @param string   $description Deskripsi detail
 */
function addLog($user_id, $role, $action, $description = '') {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR']
          ?? $_SERVER['REMOTE_ADDR']
          ?? '0.0.0.0';
    $ip = substr($ip, 0, 45); // max length
    $sql = "INSERT INTO activity_logs (user_id, role, action, description, ip_address, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())";
    try {
        insert($sql, [$user_id, $role, $action, $description, $ip]);
    } catch (Exception $e) {
        // Log gagal tidak boleh crash aplikasi
    }
}

/**
 * Generate kode invoice unik: INV-YYYYMMDD-XXXXXXXX
 */
function generateInvoiceCode() {
    return 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -8));
}

/**
 * Generate kode unik 3-digit (100-999) yang belum dipakai pada hari ini
 */
function generateUniqueCode() {
    // Coba hingga 10x untuk dapat angka yang belum terpakai
    for ($i = 0; $i < 10; $i++) {
        $code = rand(100, 999);
        $existing = fetchOne(
            "SELECT id FROM payments WHERE unique_code = ? AND DATE(created_at) = CURDATE()",
            [$code]
        );
        if (!$existing) return $code;
    }
    return rand(100, 999); // fallback
}
?>