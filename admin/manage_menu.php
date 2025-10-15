<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();
include_once __DIR__ . '/../includes/header.php';

$items = $pdo->query("SELECT * FROM MenuItems ORDER BY MenuID DESC")->fetchAll();
?>
<h2>Manage Menu</h2>
<div class="card">
<table class="table">
  <tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr>
  <?php foreach($items as $it): ?>
    <tr>
      <td><?php echo (int)$it['MenuID']; ?></td>
      <td><?php echo e($it['Name']); ?></td>
      <td><?php echo price($it['Price']); ?></td>
      <td class="actions">
        <form method="post" action="<?php echo BASE_URL; ?>/admin/save_menu_item.php" style="display:inline-block">
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="id" value="<?php echo (int)$it['MenuID']; ?>" />
          <button class="btn" onclick="return confirm('Delete this item?')">Delete</button>
        </form>
        <details>
          <summary class="btn" style="display:inline-block;cursor:pointer">Edit</summary>
          <form class="form" method="post" action="<?php echo BASE_URL; ?>/admin/save_menu_item.php">
            <input type="hidden" name="action" value="update" />
            <input type="hidden" name="id" value="<?php echo (int)$it['MenuID']; ?>" />
            <label>Name</label>
            <input class="input" name="name" value="<?php echo e($it['Name']); ?>" required />
            <label>Description</label>
            <textarea class="input" name="description" rows="3"><?php echo e($it['Description']); ?></textarea>
            <label>Price (₹)</label>
            <input class="input" name="price" type="number" step="0.01" min="0" value="<?php echo e($it['Price']); ?>" required />
            <label>Image URL/Path</label>
            <input class="input" name="image" value="<?php echo e($it['ImagePath']); ?>" />
            <button class="btn" type="submit">Update</button>
          </form>
        </details>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
