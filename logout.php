<?php
/**
 * Logout Handler
 * Menghapus session dan redirect ke halaman login
 */

session_start();
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/functions.php';

// Logout user
logout();

// Redirect ke login dengan pesan
redirect('/sistem-joki/login.php', 'Anda telah berhasil logout', 'success');
?>