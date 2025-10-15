<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Place Order</h2>
<form class="form" method="post" action="<?php echo BASE_URL; ?>/public/submit_order.php">
  <div class="card">
    <h3>Select Items</h3>
    <table class="table">
      <tr><th>Dish</th><th>Price</th><th>Qty</th><th>Line Total</th></tr>
      <?php
      $items = $pdo->query("SELECT * FROM MenuItems ORDER BY Name")->fetchAll();
      foreach ($items as $it): ?>
        <tr data-line>
          <td><?php echo e($it['Name']); ?></td>
          <td><?php echo price($it['Price']); ?></td>
          <td style="width:120px">
            <input class="input" type="number" name="qty[<?php echo (int)$it['MenuID']; ?>]" min="0" max="20" value="0" data-qty data-price="<?php echo e($it['Price']); ?>" />
          </td>
          <td>₹<span data-line-total>0.00</span></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="3" style="text-align:right"><strong>Total:</strong></td>
        <td>₹<span class="total" data-cart-total>0.00</span></td>
      </tr>
    </table>
  </div>

  <div class="card">
    <h3>Customer Details</h3>
    <div class="grid" style="grid-template-columns:1fr 1fr">
      <div>
        <label>Name</label>
        <input class="input" type="text" name="name" required />
      </div>
      <div>
        <label>Phone Number</label>
        <input class="input" type="text" name="phone" required />
      </div>
      <div>
        <label>Email</label>
        <input class="input" type="email" name="email" />
      </div>
      <div>
        <label>Address</label>
        <input class="input" type="text" name="address" />
      </div>
    </div>
  </div>

  <div class="actions">
    <button class="btn" type="submit">Submit Order</button>
  </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
