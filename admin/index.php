<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin(); // ensures admin is logged in
include_once __DIR__ . '/../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<div class="grid cards" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
  <a class="card" href="<?php echo BASE_URL; ?>/admin/manage_menu.php"><h3>Manage Menu</h3><p>Add, edit, remove dishes.</p></a>
  <a class="card" href="<?php echo BASE_URL; ?>/admin/add_menu_item.php"><h3>Add Menu Item</h3><p>Quickly add a new dish.</p></a>
  <a class="card" href="<?php echo BASE_URL; ?>/admin/manage_orders.php"><h3>Manage Orders</h3><p>View and update order status.</p></a>
  <a class="card" href="<?php echo BASE_URL; ?>/admin/customers.php"><h3>Customers</h3><p>See recent customers.</p></a>
</div>
<p class="small"><a href="<?php echo BASE_URL; ?>/admin/logout.php">Logout</a></p>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
