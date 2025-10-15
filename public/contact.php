<?php include_once __DIR__ . '/../includes/header.php'; ?>

<div style="animation: fadeInUp 0.6s ease-out;">
  <h2>Get In Touch</h2>

  <!-- Hero Contact Section -->
  <div class="card" style="background: linear-gradient(135deg, var(--pri) 0%, var(--pri-600) 100%); color: white; padding: 48px 32px; text-align: center; margin-bottom: 32px;">
    <h3 style="font-size: 2rem; margin-bottom: 16px; color: white;">We'd Love to Hear From You!</h3>
    <p style="font-size: 1.2rem; color: rgba(255,255,255,0.95); max-width: 700px; margin: 0 auto;">
      Have questions, feedback, or special requests? Our friendly team is here to help. Reach out to us anytime!
    </p>
  </div>

  <!-- Contact Form and Info Grid -->
  <div class="grid" style="grid-template-columns: 1.2fr 1fr; gap: 32px; margin-bottom: 32px;">
    <!-- Contact Form -->
    <div class="card">
      <h3 style="color: var(--pri); margin-bottom: 20px;">📝 Send Us a Message</h3>
      <form class="form" onsubmit="event.preventDefault(); alert('Thank you for your message! We will get back to you within 24 hours.'); this.reset();">
        <div>
          <label style="display: block; margin-bottom: 6px; font-weight: 600;">Your Message *</label>
          <textarea class="input" rows="5" placeholder="Tell us what's on your mind..." required></textarea>
        </div>

        <button class="btn" type="submit" style="width: 100%; padding: 14px; font-size: 1.1rem;">Send Message</button>
        <p class="small" style="text-align: center; margin: 0;">We typically respond within 24 hours</p>
      </form>
    </div>

    <!-- Contact Information -->
    <div>
      <div class="card" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); margin-bottom: 24px;">
        <h3 style="color: var(--pri); margin-bottom: 20px;">📍 Visit Us</h3>
        <div style="margin-bottom: 16px;">
          <p style="font-weight: 600; color: var(--text); margin-bottom: 4px;">Address</p>
          <p class="small">123 Food Street, Flavor Town<br>Near City Center, Main Road</p>
        </div>
        <div style="margin-bottom: 16px;">
          <p style="font-weight: 600; color: var(--text); margin-bottom: 4px;">Phone</p>
          <p class="small"><a href="tel:+919876543210" style="color: var(--pri); text-decoration: none;">+91-98765-43210</a></p>
        </div>
        <div>
          <p style="font-weight: 600; color: var(--text); margin-bottom: 4px;">Email</p>
          <p class="small"><a href="mailto:hello@smallrestaurant.local" style="color: var(--pri); text-decoration: none;">hello@smallrestaurant.local</a></p>
        </div>
      </div>

      <div class="card" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
        <h3 style="color: #f59e0b; margin-bottom: 20px;">🕐 Opening Hours</h3>
        <div style="display: grid; gap: 12px;">
          <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(0,0,0,0.1);">
            <span style="font-weight: 600;">Monday - Friday</span>
            <span class="small">11:00 - 22:00</span>
          </div>
          <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(0,0,0,0.1);">
            <span style="font-weight: 600;">Saturday</span>
            <span class="small">10:00 - 23:00</span>
          </div>
          <div style="display: flex; justify-content: space-between; padding: 8px 0;">
            <span style="font-weight: 600;">Sunday</span>
            <span class="small">10:00 - 23:00</span>
          </div>
        </div>
        <div style="background: white; padding: 12px; border-radius: 8px; margin-top: 16px; text-align: center;">
          <p style="color: #059669; font-weight: 600; margin: 0;">✅ Open All Year Round</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Contact Methods -->
  <h3 style="color: var(--pri); text-align: center; margin-bottom: 24px;">💬 Other Ways to Reach Us</h3>
  <div class="grid cards" style="margin-bottom: 32px;">
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
      <div style="font-size: 3rem; margin-bottom: 12px;">📞</div>
      <h3 style="color: #3b82f6;">Call Us</h3>
      <p class="small" style="margin-bottom: 12px;">Speak directly with our team for immediate assistance</p>
      <a href="tel:+919876543210" class="btn" style="background: #3b82f6;">+91-98765-43210</a>
    </div>

    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
      <div style="font-size: 3rem; margin-bottom: 12px;">💬</div>
      <h3 style="color: #10b981;">WhatsApp</h3>
      <p class="small" style="margin-bottom: 12px;">Chat with us on WhatsApp for quick responses</p>
      <a href="https://wa.me/919876543210" target="_blank" class="btn" style="background: #10b981;">Message on WhatsApp</a>
    </div>

    <div class="card" style="text-align: center; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
      <div style="font-size: 3rem; margin-bottom: 12px;">📧</div>
      <h3 style="color: #f59e0b;">Email Us</h3>
      <p class="small" style="margin-bottom: 12px;">Send us a detailed message and we'll respond soon</p>
      <a href="mailto:hello@smallrestaurant.local" class="btn" style="background: #f59e0b;">Send Email</a>
    </div>
  </div>

  <!-- FAQ Section -->
  <div class="card" style="background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);">
    <h3 style="color: var(--pri); text-align: center; margin-bottom: 24px;">❓ Frequently Asked Questions</h3>
    <div style="display: grid; gap: 16px;">
      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">How do I place an order?</p>
        <p class="small">Simply browse our menu, select your items, add quantities, fill in your details, and submit. You'll receive an order ID to track your order.</p>
      </div>

      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">What are your delivery charges?</p>
        <p class="small">Delivery charges vary based on distance. Free delivery for orders above ₹500 within 5km radius. Contact us for specific delivery information.</p>
      </div>

      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">Can I customize my order?</p>
        <p class="small">Yes! We're happy to accommodate special requests. Please call us at +91-98765-43210 or mention your preferences in the order notes.</p>
      </div>

      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">Do you cater for events?</p>
        <p class="small">Absolutely! We offer catering services for parties, corporate events, and special occasions. Contact us to discuss your requirements and get a quote.</p>
      </div>

      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">What payment methods do you accept?</p>
        <p class="small">We accept cash on delivery, UPI, credit/debit cards, and digital wallets. Online payment options are available at checkout.</p>
      </div>

      <div style="background: white; padding: 20px; border-radius: 12px; border-left: 4px solid var(--pri);">
        <p style="font-weight: 600; color: var(--text); margin-bottom: 8px;">How can I track my order?</p>
        <p class="small">After placing an order, you'll receive an Order ID. Use it on our <a href="<?php echo BASE_URL; ?>/public/status.php" style="color: var(--pri); font-weight: 600;">Order Status</a> page to track your order in real-time.</p>
      </div>
    </div>
  </div>

  <!-- Social Media Section -->
  <div class="card" style="background: linear-gradient(135deg, var(--pri) 0%, var(--pri-600) 100%); color: white; padding: 40px 32px; text-align: center; margin-top: 32px;">
    <h3 style="font-size: 1.8rem; margin-bottom: 16px; color: white;">🌟 Follow Us on Social Media</h3>
    <p style="font-size: 1.1rem; margin-bottom: 24px; color: rgba(255,255,255,0.95);">
      Stay updated with our latest offers, new menu items, and special events!
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
      <a href="#" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white; display: inline-flex; align-items: center; gap: 8px;">
        <span style="font-size: 1.5rem;">📘</span> Facebook
      </a>
      <a href="#" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white; display: inline-flex; align-items: center; gap: 8px;">
        <span style="font-size: 1.5rem;">📸</span> Instagram
      </a>
      <a href="#" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white; display: inline-flex; align-items: center; gap: 8px;">
        <span style="font-size: 1.5rem;">🐦</span> Twitter
      </a>
    </div>
  </div>

  <!-- Map Section (Placeholder) -->
  <div class="card" style="margin-top: 32px; padding: 0; overflow: hidden;">
    <div style="background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); padding: 60px 32px; text-align: center;">
      <div style="font-size: 4rem; margin-bottom: 16px;">🗺️</div>
      <h3 style="color: var(--pri); margin-bottom: 12px;">Find Us on the Map</h3>
      <p class="small" style="max-width: 500px; margin: 0 auto 20px;">
        Located at the heart of Flavor Town, easily accessible from all major areas
      </p>
      <a href="https://maps.google.com" target="_blank" class="btn" style="background: var(--pri);">
        Open in Google Maps
      </a>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>px; font-weight: 600;">Your Name *</label>
          <input class="input" type="text" placeholder="Enter your full name" required />
        </div>

        <div>
          <label style="display: block; margin-bottom: 6px; font-weight: 600;">Email Address *</label>
          <input class="input" type="email" placeholder="your.email@example.com" required />
        </div>

        <div>
          <label style="display: block; margin-bottom: 6px; font-weight: 600;">Phone Number</label>
          <input class="input" type="tel" placeholder="+91-XXXXX-XXXXX" />
        </div>

        <div>
          <label style="display: block; margin-bottom: 6px; font-weight: 600;">Subject</label>
          <select class="input">
            <option value="">Select a topic...</option>
            <option value="general">General Inquiry</option>
            <option value="order">Order Related</option>
            <option value="feedback">Feedback</option>
            <option value="complaint">Complaint</option>
            <option value="catering">Catering Services</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div>
          <label style="display: block; margin-bottom: 6