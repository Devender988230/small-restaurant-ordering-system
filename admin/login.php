<?php
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) redirect('/admin/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        setRole('admin'); // ensure role is admin after login
        redirect('/admin/');
    } else {
        $error = 'Invalid credentials';
    }
}

include_once __DIR__ . '/../includes/header.php';
?>
<h2>Admin Login</h2>
<form class="form" method="post">
  <?php if ($error): ?><p class="small" style="color:#b91c1c"><?php echo e($error); ?></p><?php endif; ?>
  <input class="input" name="username" placeholder="Username" required />
  <input class="input" name="password" type="password" placeholder="Password" required />
  <button class="btn" type="submit">Login</button>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
