<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
include_once __DIR__ . '/../includes/header.php';
?>
<h2>Add Menu Item</h2>
<form class="form" method="post" action="<?php echo BASE_URL; ?>/admin/save_menu_item.php">
  <input type="hidden" name="action" value="create" />
  <label>Name</label>
  <input class="input" name="name" required />
  <label>Description</label>
  <textarea class="input" name="description" rows="3"></textarea>
  <label>Price (₹)</label>
  <input class="input" name="price" type="number" step="0.01" min="0" required />
  <label>Image URL/Path</label>
  <input class="input" name="image" placeholder="/assets/images/menu/pizza.jpg" />
  <button class="btn" type="submit">Save</button>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
