<?php
/**
 * Sidebar Template
 * Menu navigasi samping berdasarkan role
 */

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/functions.php';

$role = getRole();
$currentPage = basename($_SERVER['PHP_SELF']);

// Load menu dari JSON
$menuFile = __DIR__ . '/../../config/menu.json';
$menuData = json_decode(file_get_contents($menuFile), true);
$menuItems = $menuData[$role] ?? [];

// Get notifikasi count
$notifCount = 0;
if ($role === 'admin' || $role === 'user') {
    $notifCount = getUnreadNotifCount(getUserId());
}
?>

<!-- Sidebar -->
<div class="sidebar text-white" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-heading p-3 text-center">
        <a href="/sistem-joki/index.php?view=home" class="sidebar-brand text-white text-decoration-none">
            <i class="fas fa-gamepad"></i>
            <span class="brand-text">JASA JOKI</span>
        </a>
        <small class="text-white-50 brand-text"><?= ucfirst($role) ?> Panel</small>
    </div>
    
    <hr class="sidebar-divider my-0" style="border-color: rgba(255,255,255,0.2);">
    
    <ul class="nav flex-column">
        <?php foreach ($menuItems as $item): ?>
            <?php
            $isActive = in_array($currentPage, $item['active']) ? 'active' : '';
            $badge = '';
            
            // Tampilkan badge untuk notifikasi
            if (isset($item['badge']) && $item['badge'] === 'notif_count' && $notifCount > 0) {
                $badge = '<span class="badge badge-danger badge-pill float-right">' . $notifCount . '</span>';
            }
            ?>
            <li class="nav-item">
                <a class="nav-link <?= $isActive ?>" href="<?= $item['url'] ?>">
                    <i class="fas <?= $item['icon'] ?>"></i>
                    <span class="menu-text"><?= $item['title'] ?></span>
                    <?= $badge ?>
                </a>
            </li>
        <?php endforeach; ?>
        
        <li class="nav-item mt-4">
            <a class="nav-link text-danger" href="/sistem-joki/logout.php"
            onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i>
                <span class="menu-text">Logout</span>
            </a>
        </li>
    </ul>
</div>
<!-- End Sidebar -->