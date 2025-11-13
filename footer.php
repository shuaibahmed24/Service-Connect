<footer class="footer">
  <style>
    .footer {
      background-color: #004aad;
      color: #f1f1f1;
      padding: 40px 20px 10px;
      font-family: 'Segoe UI', sans-serif;
    }

    .footer-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: auto;
    }

    .footer h3 {
      color: #ffd700;
      margin-bottom: 15px;
      font-size: 20px;
    }

    .footer p,
    .footer ul li {
      font-size: 14px;
      line-height: 1.6;
      color: #ddd;
    }

    .footer-about .tagline {
      margin-top: 10px;
      color: #ffd700;
      font-weight: bold;
      font-size: 15px;
    }

    .footer-categories ul {
      list-style: none;
      padding: 0;
    }

    .footer-categories ul li::before {
      content: "✔️ ";
      color: #ffd700;
      margin-right: 5px;
    }

    .contact-box {
      background-color: #004aad;
      padding: 12px 15px;
      border-radius: 10px;
      margin-top: 10px;
      border-left: 4px solid #ffd700;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .contact-box p {
      margin: 5px 0;
    }

    .contact-number {
      font-size: 17px;
      font-weight: bold;
      color: #ffd700;
      letter-spacing: 1px;
    }

    .contact-email {
      font-size: 15px;
      color: #ffd700;
      font-weight: bold;
    }

    .footer-social .social-icons {
      margin-top: 10px;
    }

    .footer-social .social-icons a {
      margin-right: 10px;
      display: inline-block;
    }

    .footer-social img {
      width: 28px;
      height: 28px;
      transition: transform 0.3s;
      filter: brightness(90%);
    }

    .footer-social img:hover {
      transform: scale(1.1);
      filter: brightness(120%);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      padding-top: 15px;
      border-top: 1px solid #444;
      font-size: 13px;
      color: #aaa;
    }
  </style>

  <div class="footer-container">
    
    <!-- About Section -->
    <div class="footer-about">
      <h3>Service Connect</h3>
      <p>
        Service Connect is your trusted home service partner, offering reliable and affordable services at your doorstep. Whether it's a plumbing issue, electrical fault, or cleaning need – we've got you covered with professional and verified experts.
      </p>
      <p class="tagline">One platform. Every solution.</p>
    </div>

    <!-- Services List -->
    <div class="footer-categories">
      <h3>Our Services</h3>
      <ul>
        <li>Plumbing Services</li>
        <li>Electrical Services</li>
        <li>Appliance Repairs</li>
        <li>Cleaning Services</li>
        <li>Pest Control Services</li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="footer-contact">
      <h3>Contact Us</h3>
      <div class="contact-box">
        <p><strong>📞 Phone:</strong></p>
        <p class="contact-number">+92 300 1234567</p>
        <p><strong>✉️ Email:</strong></p>
        <p class="contact-email">support@serviceconnect.pk</p>
        <p><strong>⏰ Working Hours:</strong></p>
        <p>Mon - Sat: 9:00 AM - 8:00 PM</p>
      </div>
    </div>

    <!-- Social Icons -->
    <div class="footer-social">
      <h3>Stay Connected</h3>
      <div class="social-icons">
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" title="Facebook"></a>
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Twitter" title="Twitter"></a>
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Instagram" title="Instagram"></a>
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="WhatsApp" title="WhatsApp"></a>
      </div>
    </div>

  </div>

  <!-- Bottom Section -->
  <div class="footer-bottom">
    <p>© 2025 Service Connect. All rights reserved. | Made with 💙 in Pakistan</p>
  </div>
</footer>
