<?php
require_once __DIR__ . '/../includes/functions.php';
// DB not required here, but safe to include if you prefer:
// require_once __DIR__ . '/../includes/db.php';

$role = $_POST['role'] ?? 'customer';

if ($role === 'admin') {
    if (isLoggedIn()) {
        setRole('admin');
        redirect('/admin/');
    } else {
        setRole('admin'); // reflect intent
        redirect('/admin/login.php'); // will ask for password
    }
} else {
    // Switch to customer: remove admin login flag but keep session
    unset($_SESSION['admin_logged_in']);
    setRole('customer');
    redirect('/public/index.php');
}
