<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();
include_once __DIR__ . '/../includes/header.php';

$customers = $pdo->query("SELECT * FROM Customers ORDER BY CustomerID DESC LIMIT 100")->fetchAll();
?>
<h2>Customers</h2>
<div class="card">
<table class="table">
  <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th></tr>
  <?php foreach($customers as $c): ?>
    <tr>
      <td><?php echo (int)$c['CustomerID']; ?></td>
      <td><?php echo e($c['Name']); ?></td>
      <td><?php echo e($c['PhoneNumber']); ?></td>
      <td><?php echo e($c['Email']); ?></td>
      <td><?php echo e($c['Address']); ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
