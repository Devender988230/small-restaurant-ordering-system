<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Menu</h2>
<div class="grid cards">
<?php
$stmt = $pdo->query("SELECT * FROM MenuItems ORDER BY Name");
foreach ($stmt as $item):
?>
  <div class="card">
    <img src="<?php echo e($item['ImagePath']); ?>" alt="" style="width:100%;height:140px;object-fit:cover;border-radius:12px">
    <h3><?php echo e($item['Name']); ?></h3>
    <p class="small"><?php echo e($item['Description']); ?></p>
    <p><strong><?php echo price($item['Price']); ?></strong></p>
    <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php">Order</a>
  </div>
<?php endforeach; ?>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
