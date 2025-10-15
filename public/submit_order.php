<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $qty = $_POST['qty'] ?? [];

    if (!$name || !$phone) {
        die('Name and Phone are required.');
    }

    // Insert or find customer (simple: always insert for clarity)
    $stmt = $pdo->prepare("INSERT INTO Customers (Name, PhoneNumber, Email, Address) VALUES (?,?,?,?)");
    $stmt->execute([$name, $phone, $email, $address]);
    $customerId = $pdo->lastInsertId();

    // For each selected item, create a separate order row (schema: one MenuID per order)
    $createdOrders = [];
    $now = date('Y-m-d H:i:s');

    foreach ($qty as $menuId => $q) {
        $q = (int)$q;
        if ($q > 0) {
            $stmt = $pdo->prepare("INSERT INTO Orders (CustomerID, MenuID, Quantity, OrderDate, Status) VALUES (?,?,?,?,?)");
            $stmt->execute([$customerId, (int)$menuId, $q, $now, 'Pending']);
            $createdOrders[] = $pdo->lastInsertId();
        }
    }

    include_once __DIR__ . '/../includes/header.php';
    if (count($createdOrders) > 0): ?>
        <div class="card">
            <h3>Order Placed!</h3>
            <p>Thank you, <?php echo e($name); ?>. Your order has been received.</p>
            <p><strong>Your Order ID(s):</strong> <?php echo e(implode(', ', $createdOrders)); ?></p>
            <p>Use each Order ID on the <a href="<?php echo BASE_URL; ?>/public/status.php">Order Status</a> page to track progress.</p>
        </div>
    <?php else: ?>
        <div class="card">
            <h3>No items selected</h3>
            <p>Please add at least one item.</p>
        </div>
    <?php endif;
    include_once __DIR__ . '/../includes/footer.php';
} else {
    redirect('/public/order.php');
}
?>
