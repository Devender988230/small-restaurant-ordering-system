<?php include_once __DIR__ . '/../includes/header.php'; ?>

<section class="hero">
  <div>
    <h1>Fresh, Fast &amp; Tasty</h1>
    <p>Welcome to Small Restaurant — homemade flavors, quick service, and a menu you'll love.</p>
    <div class="actions">
      <a class="btn" href="<?php echo BASE_URL; ?>/public/menu.php">View Menu</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php" style="background: rgba(255,255,255,0.2); border: 2px solid white;">Place Order</a>
    </div>
  </div>
  <div class="card">
    <h3>Today's Special</h3>
    <p>Enjoy our chef's pick with a <span class="badge">10% off</span> when you order online.</p>
    <p class="small">Open daily, 11:00–22:00</p>
  </div>
</section>

<!-- Why Choose Us Section -->
<div style="margin-top: 48px;">
  <h2 style="text-align: center;">Why Choose Us?</h2>
  <div class="grid cards">
    <div class="card" style="text-align: center;">
      <div style="font-size: 3.5rem; margin-bottom: 16px;">🍽️</div>
      <h3 style="color: var(--pri);">Delicious Menu</h3>
      <p class="small">A wide variety of dishes crafted with authentic flavors and premium ingredients to satisfy every craving.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3.5rem; margin-bottom: 16px;">⚡</div>
      <h3 style="color: var(--pri);">Quick Delivery</h3>
      <p class="small">Fast and reliable service ensures your food arrives hot, fresh, and ready to enjoy in no time.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3.5rem; margin-bottom: 16px;">💯</div>
      <h3 style="color: var(--pri);">Quality Guaranteed</h3>
      <p class="small">Every dish is prepared with care using fresh ingredients and traditional cooking methods.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3.5rem; margin-bottom: 16px;">👨‍🍳</div>
      <h3 style="color: var(--pri);">Expert Chefs</h3>
      <p class="small">Our experienced chefs bring passion and expertise to create memorable dining experiences.</p>
    </div>
  </div>
</div>

<!-- Featured Dishes Section -->
<div style="margin-top: 48px;">
  <h2 style="text-align: center;">Featured Dishes</h2>
  <div class="grid cards">
    <?php
    // Get some featured menu items (limit to 3)
    $stmt = $pdo->query("SELECT * FROM MenuItems ORDER BY MenuID LIMIT 3");
    $featured = $stmt->fetchAll();
    
    if (count($featured) > 0):
      foreach ($featured as $item):
    ?>
      <div class="card">
        <img src="<?php echo e($item['ImagePath']); ?>" alt="<?php echo e($item['Name']); ?>" style="width:100%;height:200px;object-fit:cover;border-radius:12px">
        <h3><?php echo e($item['Name']); ?></h3>
        <p class="small"><?php echo e($item['Description']); ?></p>
        <p><strong><?php echo price($item['Price']); ?></strong></p>
        <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php">Order Now</a>
      </div>
    <?php 
      endforeach;
    else:
    ?>
      <div class="card" style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
        <div style="font-size: 4rem; margin-bottom: 20px;">🍽️</div>
        <h3 style="color: var(--pri);">Our Menu is Being Prepared</h3>
        <p class="small">Check back soon for our delicious offerings!</p>
      </div>
    <?php endif; ?>
  </div>
  
  <?php if (count($featured) > 0): ?>
  <div style="text-align: center; margin-top: 24px;">
    <a class="btn" href="<?php echo BASE_URL; ?>/public/menu.php">View Full Menu</a>
  </div>
  <?php endif; ?>
</div>

<!-- How It Works Section -->
<div style="margin-top: 48px;">
  <h2 style="text-align: center;">How It Works</h2>
  <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <div style="width: 60px; height: 60px; background: var(--pri); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 16px;">1</div>
      <h3 style="color: var(--pri);">Browse Menu</h3>
      <p class="small">Explore our delicious variety of dishes and choose your favorites from our extensive menu.</p>
    </div>

    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <div style="width: 60px; height: 60px; background: var(--pri); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 16px;">2</div>
      <h3 style="color: var(--pri);">Place Order</h3>
      <p class="small">Select quantities, add your details, and submit your order with just a few clicks.</p>
    </div>

    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <div style="width: 60px; height: 60px; background: var(--pri); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 16px;">3</div>
      <h3 style="color: var(--pri);">Track Status</h3>
      <p class="small">Get your order ID and track your order status in real-time until it's ready.</p>
    </div>

    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <div style="width: 60px; height: 60px; background: var(--pri); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: bold; margin: 0 auto 16px;">4</div>
      <h3 style="color: var(--pri);">Enjoy!</h3>
      <p class="small">Receive your fresh, hot meal and enjoy every delicious bite. Bon appétit!</p>
    </div>
  </div>
</div>

<!-- Testimonials Section -->
<div style="margin-top: 48px;">
  <h2 style="text-align: center;">What Our Customers Say</h2>
  <div class="grid cards">
    <div class="card" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
      <div style="color: #f59e0b; font-size: 1.5rem; margin-bottom: 12px;">⭐⭐⭐⭐⭐</div>
      <p style="font-style: italic; margin-bottom: 12px;">"Best restaurant in town! The food is always fresh and the service is incredibly fast. Highly recommend!"</p>
      <p class="small" style="font-weight: 600;">— Rajesh Kumar</p>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
      <div style="color: #f59e0b; font-size: 1.5rem; margin-bottom: 12px;">⭐⭐⭐⭐⭐</div>
      <p style="font-style: italic; margin-bottom: 12px;">"Amazing flavors and generous portions. The online ordering system is so convenient. Love it!"</p>
      <p class="small" style="font-weight: 600;">— Priya Sharma</p>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
      <div style="color: #f59e0b; font-size: 1.5rem; margin-bottom: 12px;">⭐⭐⭐⭐⭐</div>
      <p style="font-style: italic; margin-bottom: 12px;">"Family favorite! Every dish is delicious and made with love. The perfect comfort food."</p>
      <p class="small" style="font-weight: 600;">— Amit Patel</p>
    </div>
  </div>
</div>

<!-- Call to Action -->
<div class="card" style="background: linear-gradient(135deg, var(--pri) 0%, var(--pri-600) 100%); color: white; padding: 48px 32px; text-align: center; margin-top: 48px;">
  <h2 style="font-size: 2.2rem; margin-bottom: 16px; color: white;">Hungry? Order Now!</h2>
  <p style="font-size: 1.2rem; margin-bottom: 24px; color: rgba(255,255,255,0.95); max-width: 600px; margin-left: auto; margin-right: auto;">
    Experience the taste of authentic, homemade food. Place your order today and enjoy fresh meals delivered to your door.
  </p>
  <div class="actions" style="justify-content: center;">
    <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php" style="background: white; color: var(--pri); font-size: 1.1rem; padding: 14px 32px;">Order Now</a>
    <a class="btn" href="<?php echo BASE_URL; ?>/public/contact.php" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white; font-size: 1.1rem; padding: 14px 32px;">Contact Us</a>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>