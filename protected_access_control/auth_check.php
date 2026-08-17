<?php
// protected_access_control/auth_check.php
// Reusable authentication and authorization functions

// PROTECTION 1: Check if user is logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?error=Please login first');
        exit;
    }
}

// PROTECTION 2: Check if user is admin
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: dashboard.php?error=Access denied. Admin only.');
        exit;
    }
}

// PROTECTION 3: Check if user owns the resource
function check_ownership($resource_user_id) {
    if ($_SESSION['user_id'] !== $resource_user_id) {
        header('Location: dashboard.php?error=Access denied. You can only view your own data.');
        exit;
    }
}

// PROTECTION 4: Check if user owns the resource OR is admin
function check_ownership_or_admin($resource_user_id) {
    if ($_SESSION['user_id'] !== $resource_user_id && $_SESSION['role'] !== 'admin') {
        header('Location: dashboard.php?error=Access denied.');
        exit;
    }
}
?>
