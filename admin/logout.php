<?php
require_once __DIR__ . '/../includes/functions.php';
unset($_SESSION['admin_logged_in']); // only unset the admin flag
setRole('customer');                 // explicitly set role to customer
redirect('/admin/login.php');
