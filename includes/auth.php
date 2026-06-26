<?php
/**
 * Session & Authentication Helpers
 * Criminal Management System
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin (used on admin-only pages/actions)
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php?error=access_denied");
        exit();
    }
}

function current_role() {
    return $_SESSION['role'] ?? null;
}

function is_admin() {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function e($value) {
    // Helper to safely print values into HTML and prevent XSS
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
