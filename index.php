<!DOCTYPE html>
<head>
  <meta charset="UTF-8">
  <title>Home page - Service Connect</title>
  <link rel="stylesheet" href="booking.css">
</head>

    <header>
    <div class="logo">
  <img src="images/website logo.png" alt="Logo" class="logo-img">
  <span>Service <strong>Connect</strong></span>
</div>

    <nav>
      <a href="why service connect.html">Why Service Connect</a>
      <a href="track my order.html">Track my order</a>
      <a href="work with us/work with us.html">Work with us</a>
      <a href="tel:+923001234567" class="call-button">Call us 📞</a>

    </nav>
  </header>

  <section class="hero">
    <div class="hero-left">
      <h1><strong><span>Connecting homes</span></strong>  With skill hands</h1>
      <p>
          Service Connect is a reliable, easy-to-use platform designed to connect homeowners and businesses with trusted local professionals across a variety of essential home services. Whether you're facing an urgent repair or simply want to maintain a clean, safe, and fully functional living environment, Service Connect is here to help. Our goal is to make your life easier by bringing qualified experts directly to your doorstep with just a few clicks.
          <br><br>
          We proudly offer a variety of services including Plumbing, Electrical Work, Appliance Repair, Cleaning Services, and Pest Control. Our experienced service providers are carefully selected to ensure top-quality work, timely delivery, and complete customer satisfaction all at your convenience.
      </p>
<div class="search-box">
    <input type="text" id="searchInput" placeholder="Search service...">
    <div class="suggestions" id="suggestionsBox"></div>
  </div>

  <script>
    const services = [
      "Plumbing ",
      "Bathroom plumbing",
      "Geyser installation & repair",
      "Kitchen Plumbing",
      "Water motor repair",
      "Water Tank repair",
      "Carpet Cleaning",
      "Kitchen Cleaning",
      "Sofa Cleaning",
      "Window Cleaning",
      "Bathroom Cleaning",
      "Matress Cleaning",
      "Glass Cleaning",
      "Floor Cleaning",
      "Curtain Cleaning",
      "Deep Cleaning",
      "Electricin Service",
      "UPS install & repair",
      "pest control Service",
      "Water Tank Cleaning",
      "AC installation & repair",
      "Fan installation & repair",
      "Dishwasher repair",
      "Microwave Repair",
      "Stone Oven repair",
      "Washing machine repair",
      "Water dispancer Repair",
      "Refrigerator & deep freezer Repair"
    ];

    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('suggestionsBox');

    searchInput.addEventListener('input', function () {
      const input = this.value.toLowerCase();
      suggestionsBox.innerHTML = '';

      if (input) {
        const filtered = services.filter(service => service.toLowerCase().includes(input));
        filtered.forEach(service => {
          const div = document.createElement('div');
          div.textContent = service;
          div.onclick = () => {
            searchInput.value = service;
            suggestionsBox.innerHTML = '';
          };
          suggestionsBox.appendChild(div);
        });
      }
    });

    // Close suggestions when clicking outside
    document.addEventListener('click', function (e) {
      if (!document.querySelector('.search-box').contains(e.target)) {
        suggestionsBox.innerHTML = '';
      }
    });
  </script>
    </div>

<div class="hero-right">
  <form class="booking-form" action="submit_booking.php" method="POST">
    <h2>Book your service</h2>
    <input type="text" name="name" placeholder="Name" required />
    <input type="text" name="phone" placeholder="03XXXXXXXXX" required />
    
    <select name="service" required>
      <option value="">Select Service</option>
      <option>Geyser installation & repair</option>
      <option>Bathroom Plumbing</option>
      <option>Water motor repair</option>
      <option>Water tank plumbing</option>
      <option>Kitchen Plumbing</option>
      <option>AC installation & repair</option>
      <option>Fan installation & repair</option>
      <option>Refrigerator/deep freezer repair</option>
      <option>Microwave repair</option>
      <option>Stone oven repair</option>
      <option>Dishwasher repair</option>
      <option>Washing Machine repair</option>
      <option>Water dispenser repair</option>
      <option>Electrician services</option>
      <option>UPS install & repair Services</option>
      <option>Pest Control service</option>
      <option>Water tank cleaning</option>
      <option>Bathroom cleaning</option>
      <option>Carpet cleaning</option>
      <option>Curtain cleaning</option>
      <option>Deep Cleaning</option>
      <option>Glass Cleaning</option>
      <option>Floor cleaning</option>
      <option>Mattress Cleaning</option>
      <option>Sofa Cleaning</option>
      <option>Window Cleaning</option>
      <option>Kitchen cleaning</option>
    </select>

    <select name="city" required>
      <option value="">Select City</option>
      <option>Lahore</option>
    </select>

    <input type="text" name="address" placeholder="Address" required />
    <button type="submit">Request a Call</button>
  </form>
</div>

<section class="top-services">
  <h2>Our Top Services</h2>
  <p>Service Connect provides ultimate installations, repairs, maintenance, and grooming services at your doorstep.</p>
  <div class="top-service-boxes">
 <div class="service-card">
  <img src="images/plumber pic.jpg" alt="Plumber" />
  <p>Plumber Services</p>
  <a href="plumber-services.html" class="service-btn">Book Now</a>
</div>

    <div class="service-card">
      <img src="images/appliance repair.jpg" alt="Appliance Repair" />
      <p>Appliance Repair Services</p>
      <a href="appliance repair-services.html" class="service-btn">Book Now</a>
      
    </div>
    <div class="service-card">
      <img src="images/electrision pic.jpg" alt="Electrical Services" />
      <p>Electrical Services</p>
       <a href="electrical-services.html" class="service-btn">Book Now</a>

    </div>
    <div class="service-card">
      <img src="images/cleaning pic.jpg" alt="Cleaning Services" />
      <p>Cleaning Services</p>
      <a href="cleaning-services.html" class="service-btn">Book Now</a>
    </div>
    <div class="service-card">
      <img src="images/pest control pic.jpg" alt="Pest control services" />
      <p>Pest control Services</p>
      <a href="pest control-services.html" class="service-btn">Book Now</a>
    </div>
  </div>
</section>

<section class="why-service-connect">
  <div class="why-container">
    <div class="why-text">
      <h2>Connecting You to Quality Service</h2>
      <p>
        At Booking a service through Service Connect is simple and hassle-free. Just select your location, choose the service you need, and we’ll match you with a skilled professional in your area. You can view details, schedule a time that suits you, and track your request — all from one easy-to-use platform.
      </p>
      <p>
         Every service provider in our network is carefully selected and background-checked to ensure quality, safety, and professionalism. We partner only with those who meet our high standards, so you can rest assured that the person walking through your door is experienced, respectful, and fully equipped for the job.
      </p>
      <p>At Service Connect, we don’t just complete jobs — we build long-term relationships with our customers. That means showing up on time, doing the work right the first time, and following up to make sure you’re satisfied. We're committed to setting a new standard in home services across the region.</p>
    </div>
    <div class="why-image">
      <img src="images/service connect pic.webp" alt="Service Connect Benefits">
    </div>
  </div>

  <div class="features-section">
    <h3>What Makes Us Unique?</h3>
    <div class="features-grid">
      <div class="feature-card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Verified Experts">
        <h4>Verified Experts</h4>
        <p>All our service providers are background-checked, trained, and experienced to ensure your safety and satisfaction.</p>
      </div>
      <div class="feature-card">
        <img src="https://cdn-icons-png.flaticon.com/512/1256/1256650.png" alt="Instant Booking">
        <h4>Instant Booking</h4>
        <p>Book any service in seconds using our simple and secure platform. Real-time availability and fast confirmation.</p>
      </div>
      <div class="feature-card">
        <img src="https://cdn-icons-png.flaticon.com/512/3103/3103459.png" alt="Support & Feedback">
        <h4>24/7 Support</h4>
        <p>Our support team is here for you anytime. Get quick answers, resolve concerns, or provide feedback easily.</p>
      </div>
    </div>
  </div>
</section>



<footer class="footer">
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
        <p class="contact-number">+92 3014738095</p>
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



</body>
</html>
