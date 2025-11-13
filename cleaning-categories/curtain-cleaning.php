<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Curtain Cleaning - Service Connect</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Roboto', sans-serif;
    }

    body {
      background: #f5f5f5;
      padding: 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      background: #fff;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      border-radius: 10px;
    }

    .info-box {
      flex: 1;
      min-width: 300px;
    }

    .info-box img {
      max-width: 100%;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .info-box h2 {
      color:  #004aad;
      margin-bottom: 10px;
    }

    .info-box p {
      color: #444;
      line-height: 1.6;
    }

    .form-box {
      flex: 1;
      min-width: 300px;
    }

    .form-box h3 {
      margin-bottom: 20px;
      color: #333;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, textarea, select {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    textarea {
      resize: vertical;
    }

    button {
      padding: 12px;
      background:  #004aad;
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #1565c0;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    
    <!-- Left: Image & Info -->
    <div class="info-box">
      <h2>Curtain Cleaning - Service Connect</h2>
      <p> Curtains enhance the beauty of your home but also trap dust, allergens, and odors over time. At Service Connect, we offer expert curtain cleaning services that bring back the freshness and elegance of your drapes.</p>
      <img src="images/curtain cleaning pic.jpg" alt="Curtain Cleaning">
      <p>
          Our professionals use safe and effective cleaning methods to remove dirt, stains, and bacteria—whether your curtains are made of delicate fabrics or heavy materials. We handle everything from removal to reinstallation, ensuring a hassle-free experience. Give your space a clean and healthy upgrade with our reliable curtain cleaning services.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="curtain_type" required>
          <option value="">Select Curtain Type</option>
          <option>Sheer Curtains</option>
          <option>Heavy/Drapery Curtains</option>
          <option>Blackout Curtains</option>
          <option>Roman Shades</option>
        </select>

        <select name="cleaning_method" required>
          <option value="">Cleaning Method</option>
          <option>Dry Cleaning</option>
          <option>Steam Cleaning</option>
          <option>Hand Wash</option>
          <option>On-Site Wash</option>
        </select>

        <textarea name="details" rows="4" placeholder="Mention number of curtains or any other instructions (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
