<?php
/**
 * Sidebar Template — Dark Gaming Theme
 */
require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/functions.php';

$role        = getRole();
$currentPage = basename($_SERVER['PHP_SELF']);
$menuData    = json_decode(file_get_contents(__DIR__ . '/../../config/menu.json'), true);
$menuItems   = $menuData[$role] ?? [];
$notifCount  = ($role === 'admin' || $role === 'user') ? getUnreadNotifCount(getUserId()) : 0;
$username    = getUsername();
$initial     = strtoupper(substr($username ?? 'U', 0, 1));
?>

<div class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-heading">
        <div class="sidebar-logo-icon">
            <i class="fas fa-gamepad"></i>
        </div>
        <span class="sidebar-brand-text">KAREN GAMING</span>
    </div>

    <!-- User Badge -->
    <div style="padding: 12px 16px; border-bottom: 1px solid var(--border);">
        <div style="display:flex; align-items:center; gap:10px; overflow:hidden;">
            <div style="width:36px;height:36px;background:var(--accent-g);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;color:#fff;flex-shrink:0;">
                <?= $initial ?>
            </div>
            <div class="sidebar-brand-text" style="font-family:'Inter',sans-serif; font-size:.8rem;">
                <div style="font-weight:600; color:var(--text-1);"><?= clean($username) ?></div>
                <div style="color:var(--text-3); font-size:.7rem; text-transform:uppercase; letter-spacing:.05em;"><?= ucfirst($role) ?></div>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <?php foreach ($menuItems as $item):
                $isActive = in_array($currentPage, $item['active']) ? 'active' : '';
                $badgeHtml = '';
                if (isset($item['badge']) && $item['badge'] === 'notif_count' && $notifCount > 0) {
                    $badgeHtml = '<span class="sidebar-badge">' . $notifCount . '</span>';
                }
            ?>
            <li class="nav-item">
                <a class="nav-link <?= $isActive ?>" href="<?= $item['url'] ?>">
                    <i class="fas <?= $item['icon'] ?>"></i>
                    <span class="menu-text"><?= $item['title'] ?></span>
                    <?= $badgeHtml ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Logout -->
    <div class="sidebar-logout">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="/sistem-joki/logout.php"
                   onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>