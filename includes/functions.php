<?php

require_once __DIR__ . '/../config/config.php';

session_start();

// --------- Helpers ----------
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
function price($num) {
    return '₹' . number_format((float)$num, 2);
}
function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

// --------- Auth ----------
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/admin/login.php');
    }
}

// --------- Roles (Customer/Admin) ----------
function currentRole() {
    if (!isset($_SESSION['role'])) {
        $_SESSION['role'] = 'customer';
    }
    return $_SESSION['role'];
}
function setRole($role) {
    $_SESSION['role'] = ($role === 'admin') ? 'admin' : 'customer';
}
function isAdmin() {
    // Admin role + actually logged in
    return currentRole() === 'admin' && isLoggedIn();
}
