<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Carpet Cleaning - Service Connect</title>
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
      <h2>Carpet Cleaning - Service Connect</h2>
       <p> Your carpets silently collect dust, allergens, and bacteria over time, making regular cleaning essential for a healthy indoor environment. At Service Connect, we provide professional carpet cleaning services designed to restore the freshness and beauty of your carpets.  </p>
      <img src="images/carpet cleaning pic.jpg" alt="Carpet Cleaning Service">
      <p>
         Using advanced equipment and eco-friendly cleaning solutions, our trained experts remove deep-seated dirt, stains, and odors without damaging the fabric. Whether it's a home or office, we ensure your carpets look vibrant, feel soft, and smell fresh. Trust Service Connect for reliable, hygienic, and deep carpet cleaning at your convenience.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="carpet_type" required>
          <option value="">Select Carpet Type</option>
          <option>Woolen Carpet</option>
          <option>Silk Carpet</option>
          <option>Shaggy Carpet</option>
          <option>Persian Carpet</option>
          <option>Wall-to-Wall Carpet</option>
        </select>

        <select name="cleaning_type" required>
          <option value="">Cleaning Method</option>
          <option>Steam Cleaning</option>
          <option>Dry Cleaning</option>
          <option>Shampoo Wash</option>
          <option>Spot/Stain Removal</option>
        </select>

        <textarea name="details" rows="4" placeholder="Mention carpet size or area (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
