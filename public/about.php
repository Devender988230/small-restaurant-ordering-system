<?php include_once __DIR__ . '/../includes/header.php'; ?>

<div style="animation: fadeInUp 0.6s ease-out;">
  <h2>About Us</h2>
  
  <!-- Hero Section -->
  <div class="card" style="background: linear-gradient(135deg, var(--pri) 0%, var(--pri-600) 100%); color: white; padding: 48px 32px; text-align: center; margin-bottom: 32px;">
    <h3 style="font-size: 2rem; margin-bottom: 16px; color: white;">Welcome to Small Restaurant</h3>
    <p style="font-size: 1.2rem; color: rgba(255,255,255,0.95); max-width: 800px; margin: 0 auto;">
      We're a small, family-run restaurant serving fresh, seasonal dishes. Our values are simple: good ingredients, simple cooking, and friendly service.
    </p>
  </div>

  <!-- Our Story -->
  <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
    <div class="card">
      <h3 style="color: var(--pri); margin-bottom: 16px;">🍳 Our Story</h3>
      <p>Founded in 2020, Small Restaurant started as a dream to bring authentic, home-cooked meals to our community. What began in a tiny kitchen has grown into a beloved local spot where families gather and food lovers unite.</p>
      <p style="margin-top: 12px;">Every dish is prepared with love, using recipes passed down through generations and ingredients sourced from local farmers and suppliers.</p>
    </div>

    <div class="card">
      <h3 style="color: var(--pri); margin-bottom: 16px;">🎯 Our Mission</h3>
      <p>To provide delicious, wholesome meals that bring people together. We believe that great food doesn't have to be complicated – it just needs to be made with care and served with a smile.</p>
      <p style="margin-top: 12px;">We're committed to sustainability, supporting local producers, and creating a warm, welcoming atmosphere for everyone who walks through our doors.</p>
    </div>
  </div>

  <!-- What Makes Us Special -->
  <h3 style="color: var(--pri); font-size: 1.8rem; margin-bottom: 24px; text-align: center;">✨ What Makes Us Special</h3>
  
  <div class="grid cards" style="margin-bottom: 32px;">
    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">🥗</div>
      <h3 style="color: var(--pri);">Fresh Ingredients</h3>
      <p class="small">We source our ingredients daily from local farms and markets, ensuring every meal is made with the freshest produce.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">👨‍🍳</div>
      <h3 style="color: var(--pri);">Expert Chefs</h3>
      <p class="small">Our talented chefs bring years of experience and passion to every dish they create, blending traditional and modern techniques.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">❤️</div>
      <h3 style="color: var(--pri);">Made with Love</h3>
      <p class="small">Every meal is prepared with attention to detail and genuine care, because we treat our customers like family.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">⚡</div>
      <h3 style="color: var(--pri);">Fast Service</h3>
      <p class="small">Quick doesn't mean compromising on quality. We serve delicious food promptly without cutting corners.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">🌱</div>
      <h3 style="color: var(--pri);">Sustainable</h3>
      <p class="small">We're committed to eco-friendly practices, from biodegradable packaging to minimizing food waste.</p>
    </div>

    <div class="card" style="text-align: center;">
      <div style="font-size: 3rem; margin-bottom: 12px;">😊</div>
      <h3 style="color: var(--pri);">Friendly Service</h3>
      <p class="small">Our team is dedicated to making your dining experience memorable with warm hospitality and attentive service.</p>
    </div>
  </div>

  <!-- Hours & Contact Info -->
  <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
    <div class="card" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <h3 style="color: var(--pri); margin-bottom: 16px;">🕐 Opening Hours</h3>
      <table style="width: 100%; border: none;">
        <tr style="border: none;">
          <td style="border: none; padding: 8px 0; font-weight: 600;">Monday - Friday</td>
          <td style="border: none; padding: 8px 0; text-align: right;">11:00 AM - 10:00 PM</td>
        </tr>
        <tr style="border: none;">
          <td style="border: none; padding: 8px 0; font-weight: 600;">Saturday - Sunday</td>
          <td style="border: none; padding: 8px 0; text-align: right;">10:00 AM - 11:00 PM</td>
        </tr>
        <tr style="border: none;">
          <td colspan="2" style="border: none; padding: 12px 0 0 0; color: var(--pri); font-weight: 600; text-align: center;">
            Open daily, all year round!
          </td>
        </tr>
      </table>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
      <h3 style="color: var(--pri); margin-bottom: 16px;">📍 Find Us</h3>
      <p><strong>Address:</strong><br>123 Food Street, Flavor Town</p>
      <p style="margin-top: 12px;"><strong>Phone:</strong><br>+91-98765-43210</p>
      <p style="margin-top: 12px;"><strong>Email:</strong><br>hello@smallrestaurant.local</p>
    </div>
  </div>

  <!-- Call to Action -->
  <div class="card" style="background: linear-gradient(135deg, var(--pri) 0%, var(--pri-600) 100%); color: white; padding: 40px 32px; text-align: center;">
    <h3 style="font-size: 2rem; margin-bottom: 16px; color: white;">Ready to Experience Amazing Food?</h3>
    <p style="font-size: 1.1rem; margin-bottom: 24px; color: rgba(255,255,255,0.95);">
      Join us for a delightful dining experience. Order online or visit us today!
    </p>
    <div class="actions" style="justify-content: center;">
      <a class="btn" href="<?php echo BASE_URL; ?>/public/menu.php" style="background: white; color: var(--pri);">View Menu</a>
      <a class="btn" href="<?php echo BASE_URL; ?>/public/order.php" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white;">Place Order Now</a>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>