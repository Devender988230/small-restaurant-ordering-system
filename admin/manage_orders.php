<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? 'Pending';
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE Orders SET Status=? WHERE OrderID=?");
        $stmt->execute([$status, $id]);
    }
    redirect('/admin/manage_orders.php');
}

include_once __DIR__ . '/../includes/header.php';

$orders = $pdo->query("SELECT o.*, m.Name AS MenuName, c.Name AS CustomerName, c.PhoneNumber
FROM Orders o
JOIN MenuItems m ON o.MenuID = m.MenuID
JOIN Customers c ON o.CustomerID = c.CustomerID
ORDER BY o.OrderID DESC
")->fetchAll();
?>
<h2>Manage Orders</h2>
<div class="card">
<table class="table">
  <tr><th>Order ID</th><th>Customer</th><th>Item</th><th>Qty</th><th>Status</th><th>Action</th></tr>
  <?php foreach($orders as $o): ?>
    <tr>
      <td><?php echo (int)$o['OrderID']; ?></td>
      <td><?php echo e($o['CustomerName']); ?> <span class="small">(<?php echo e($o['PhoneNumber']); ?>)</span></td>
      <td><?php echo e($o['MenuName']); ?></td>
      <td><?php echo (int)$o['Quantity']; ?></td>
      <td><?php echo e($o['Status']); ?></td>
      <td>
        <form method="post" class="actions">
          <input type="hidden" name="order_id" value="<?php echo (int)$o['OrderID']; ?>" />
          <select name="status" class="input" style="max-width:160px">
            <?php foreach (['Pending','Preparing','Ready','Completed','Cancelled'] as $st): ?>
              <option value="<?php echo $st; ?>" <?php if($o['Status']===$st) echo 'selected'; ?>><?php echo $st; ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn" type="submit">Save</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
