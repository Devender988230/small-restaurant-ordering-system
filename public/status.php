<?php include_once __DIR__ . '/../includes/header.php'; ?>

<div style="animation: fadeInUp 0.6s ease-out;">
  <h2>Track Your Order</h2>
  
  <!-- Search Form -->
  <div class="card" style="max-width: 600px; margin: 0 auto 32px; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
    <h3 style="color: var(--pri); margin-bottom: 16px; text-align: center;">🔍 Enter Your Order ID</h3>
    <p class="small" style="text-align: center; margin-bottom: 20px;">Enter your order ID below to check the status of your order in real-time.</p>
    
    <form class="form" method="get">
      <div style="display: flex; gap: 12px; align-items: stretch;">
        <input class="input" type="number" min="1" name="id" placeholder="Enter Order ID (e.g., 123)" value="<?php echo e($_GET['id'] ?? ''); ?>" required style="flex: 1;" />
        <button class="btn" type="submit" style="padding: 12px 32px;">Check Status</button>
      </div>
    </form>
  </div>

  <?php
  if (!empty($_GET['id'])) {
      $id = (int)$_GET['id'];
      $stmt = $pdo->prepare("SELECT o.*, m.Name AS MenuName, m.Price, c.Name AS CustomerName, c.PhoneNumber, c.Email 
                             FROM Orders o
                             JOIN MenuItems m ON o.MenuID = m.MenuID
                             JOIN Customers c ON o.CustomerID = c.CustomerID
                             WHERE o.OrderID = ?");
      $stmt->execute([$id]);
      $order = $stmt->fetch();
      
      if ($order):
          // Determine status styling
          $statusColor = '';
          $statusBg = '';
          $statusIcon = '';
          
          switch(strtolower($order['Status'])) {
              case 'pending':
                  $statusColor = '#f59e0b';
                  $statusBg = 'linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%)';
                  $statusIcon = '⏳';
                  break;
              case 'preparing':
              case 'cooking':
                  $statusColor = '#3b82f6';
                  $statusBg = 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)';
                  $statusIcon = '👨‍🍳';
                  break;
              case 'ready':
                  $statusColor = '#10b981';
                  $statusBg = 'linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%)';
                  $statusIcon = '✅';
                  break;
              case 'delivered':
              case 'completed':
                  $statusColor = '#059669';
                  $statusBg = 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)';
                  $statusIcon = '🎉';
                  break;
              case 'cancelled':
                  $statusColor = '#ef4444';
                  $statusBg = 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)';
                  $statusIcon = '❌';
                  break;
              default:
                  $statusColor = '#6b7280';
                  $statusBg = 'linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%)';
                  $statusIcon = '📋';
          }
  ?>
  
  <!-- Order Details Card -->
  <div class="card" style="max-width: 800px; margin: 0 auto 24px; background: <?php echo $statusBg; ?>; border: 2px solid <?php echo $statusColor; ?>;">
    <div style="text-align: center; margin-bottom: 24px;">
      <div style="font-size: 4rem; margin-bottom: 12px;"><?php echo $statusIcon; ?></div>
      <h3 style="color: <?php echo $statusColor; ?>; font-size: 2rem; margin-bottom: 8px;">
        Order #<?php echo e($id); ?>
      </h3>
      <div style="display: inline-block; padding: 10px 24px; border-radius: 999px; background: <?php echo $statusColor; ?>; color: white; font-weight: 700; font-size: 1.2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <?php echo strtoupper(e($order['Status'])); ?>
      </div>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px;">
      <h3 style="color: var(--pri); margin-bottom: 16px; border-bottom: 2px solid var(--border); padding-bottom: 8px;">📦 Order Details</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Item</p>
          <p style="font-size: 1.1rem; font-weight: 600;"><?php echo e($order['MenuName']); ?></p>
        </div>
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Quantity</p>
          <p style="font-size: 1.1rem; font-weight: 600;"><?php echo (int)$order['Quantity']; ?> × <?php echo price($order['Price']); ?></p>
        </div>
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Total Amount</p>
          <p style="font-size: 1.3rem; font-weight: 700; color: var(--pri);"><?php echo price($order['Price'] * $order['Quantity']); ?></p>
        </div>
      </div>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; margin-bottom: 20px;">
      <h3 style="color: var(--pri); margin-bottom: 16px; border-bottom: 2px solid var(--border); padding-bottom: 8px;">👤 Customer Information</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Name</p>
          <p style="font-size: 1.1rem;"><?php echo e($order['CustomerName']); ?></p>
        </div>
        <?php if (!empty($order['PhoneNumber'])): ?>
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Phone</p>
          <p style="font-size: 1.1rem;"><?php echo e($order['PhoneNumber']); ?></p>
        </div>
        <?php endif; ?>
        <?php if (!empty($order['Email'])): ?>
        <div>
          <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Email</p>
          <p style="font-size: 1.1rem;"><?php echo e($order['Email']); ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px;">
      <h3 style="color: var(--pri); margin-bottom: 16px; border-bottom: 2px solid var(--border); padding-bottom: 8px;">🕐 Timeline</h3>
      <p class="small" style="margin-bottom: 4px; font-weight: 600; color: var(--muted);">Order Placed</p>
      <p style="font-size: 1.1rem; margin-bottom: 16px;"><?php echo e($order['OrderDate']); ?></p>
      
      <div style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); padding: 16px; border-radius: 8px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--pri); margin-bottom: 4px;">Current Status Updates</p>
        <p class="small">Your order is currently <strong><?php echo strtolower(e($order['Status'])); ?></strong>. 
        <?php 
        switch(strtolower($order['Status'])) {
            case 'pending':
                echo 'We have received your order and will start preparing it shortly.';
                break;
            case 'preparing':
            case 'cooking':
                echo 'Our chefs are preparing your delicious meal with care.';
                break;
            case 'ready':
                echo 'Your order is ready! Please pick it up or wait for delivery.';
                break;
            case 'delivered':
            case 'completed':
                echo 'Your order has been successfully delivered. Enjoy your meal!';
                break;
            case 'cancelled':
                echo 'This order has been cancelled. Please contact us if you have any questions.';
                break;
        }
        ?></p>
      </div>
    </div>
  </div>

  <div style="text-align: center; margin-top: 24px;">
    <a class="btn" href="<?php echo BASE_URL; ?>/public/status.php">Track Another Order</a>
    <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php" style="background: white; color: var(--pri); border: 2px solid var(--pri);">Place New Order</a>
  </div>

  <?php
      else:
  ?>
  <!-- Order Not Found -->
  <div class="card" style="max-width: 600px; margin: 0 auto; text-align: center; padding: 60px 32px; background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border: 2px solid #ef4444;">
    <div style="font-size: 5rem; margin-bottom: 20px;">🔍</div>
    <h3 style="color: #dc2626; font-size: 1.8rem; margin-bottom: 12px;">Order Not Found</h3>
    <p style="color: #991b1b; margin-bottom: 24px;">We couldn't find an order with ID <strong>#<?php echo e($id); ?></strong></p>
    <p class="small" style="color: #991b1b; margin-bottom: 24px;">Please check your order ID and try again, or contact us if you need assistance.</p>
    <a class="btn" href="<?php echo BASE_URL; ?>/public/status.php" style="background: #dc2626;">Try Again</a>
  </div>
  <?php
      endif;
  } else {
  ?>
  
  <!-- Information Section (when no search yet) -->
  <div style="margin-top: 32px;">
    <h3 style="color: var(--pri); text-align: center; margin-bottom: 24px;">📱 How to Track Your Order</h3>
    <div class="grid cards">
      <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 12px;">📧</div>
        <h3 style="color: var(--pri);">Check Your Email</h3>
        <p class="small">After placing an order, you'll receive an order ID via email confirmation.</p>
      </div>

      <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 12px;">🔢</div>
        <h3 style="color: var(--pri);">Enter Order ID</h3>
        <p class="small">Enter your unique order ID in the search box above to track your order.</p>
      </div>

      <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 12px;">📊</div>
        <h3 style="color: var(--pri);">Real-Time Updates</h3>
        <p class="small">Get instant updates on your order status from preparation to delivery.</p>
      </div>
    </div>
  </div>

  <!-- Order Status Legend -->
  <div class="card" style="margin-top: 32px; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
    <h3 style="color: var(--pri); text-align: center; margin-bottom: 24px;">📋 Order Status Guide</h3>
    <div style="display: grid; gap: 16px;">
      <div style="display: flex; align-items: center; gap: 12px; background: white; padding: 16px; border-radius: 8px;">
        <div style="font-size: 2rem;">⏳</div>
        <div style="flex: 1;">
          <strong style="color: #f59e0b;">Pending</strong>
          <p class="small" style="margin: 0;">We've received your order and will start preparing it soon.</p>
        </div>
      </div>

      <div style="display: flex; align-items: center; gap: 12px; background: white; padding: 16px; border-radius: 8px;">
        <div style="font-size: 2rem;">👨‍🍳</div>
        <div style="flex: 1;">
          <strong style="color: #3b82f6;">Preparing</strong>
          <p class="small" style="margin: 0;">Our chefs are cooking your meal with love and care.</p>
        </div>
      </div>

      <div style="display: flex; align-items: center; gap: 12px; background: white; padding: 16px; border-radius: 8px;">
        <div style="font-size: 2rem;">✅</div>
        <div style="flex: 1;">
          <strong style="color: #10b981;">Ready</strong>
          <p class="small" style="margin: 0;">Your order is ready for pickup or on its way to you!</p>
        </div>
      </div>

      <div style="display: flex; align-items: center; gap: 12px; background: white; padding: 16px; border-radius: 8px;">
        <div style="font-size: 2rem;">🎉</div>
        <div style="flex: 1;">
          <strong style="color: #059669;">Delivered</strong>
          <p class="small" style="margin: 0;">Enjoy your meal! Thank you for your order.</p>
        </div>
      </div>
    </div>
  </div>

  <?php } ?>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>