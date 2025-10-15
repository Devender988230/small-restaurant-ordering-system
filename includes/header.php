<?php require_once __DIR__ . '/db.php'; require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Small Restaurant</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css" />
  <script defer src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container nav">
      <a class="brand" href="<?php echo BASE_URL; ?>/public/index.php">🍽️ Small Restaurant</a>
      <?php if (isAdmin()): ?>
        <span class="badge">Admin</span>
      <?php endif; ?>

      <nav style="display:flex; align-items:center; gap:12px; flex-wrap:wrap">
        <a href="<?php echo BASE_URL; ?>/public/index.php">Home</a>
        <a href="<?php echo BASE_URL; ?>/public/about.php">About</a>
        <a href="<?php echo BASE_URL; ?>/public/menu.php">Menu</a>
        <a href="<?php echo BASE_URL; ?>/public/order.php">Place Order</a>
        <a href="<?php echo BASE_URL; ?>/public/status.php">Order Status</a>
        <a href="<?php echo BASE_URL; ?>/public/contact.php">Contact</a>
        <a class="admin" href="<?php echo BASE_URL; ?>/admin/">Admin</a>

        <!-- Role Switcher -->
        <form method="post" action="<?php echo BASE_URL; ?>/public/switch_role.php" style="margin-left:auto; display:flex; align-items:center; gap:8px">
          <label class="small" for="roleSelect">Role:</label>
          <select id="roleSelect" name="role" class="input" style="max-width:160px" onchange="this.form.submit()">
            <option value="customer" <?php echo currentRole()==='customer' ? 'selected' : ''; ?>>Customer</option>
            <option value="admin" <?php echo currentRole()==='admin' ? 'selected' : ''; ?>>Admin</option>
          </select>
          <noscript><button class="btn" type="submit">Switch</button></noscript>
        </form>
      </nav>
    </div>
  </header>
  <main class="container">
