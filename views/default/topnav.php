<?php
/**
 * Top Navigation Bar
 * Navigation bar di bagian atas halaman
 */

require_once __DIR__ . '/../../lib/auth.php';

$username = getUsername();
$role = getRole();
?>

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-light topnav">
    <button class="btn btn-link" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="ml-auto d-flex align-items-center">
        <!-- User Info -->
        <div class="dropdown">
            <button class="btn btn-link dropdown-toggle text-dark text-decoration-none" 
                    type="button" id="userDropdown" data-toggle="dropdown">
                <i class="fas fa-user-circle fa-lg"></i>
                <span class="ml-2"><?= clean($username) ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <div class="dropdown-header">
                    <strong><?= clean($username) ?></strong>
                    <br>
                    <small class="text-muted"><?= ucfirst($role) ?></small>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="/sistem-joki/logout.php" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>
<!-- End Top Navigation -->

<script>
// Sidebar toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('d-none');
        });
    }
});
</script>