<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sofa Cleaning - Service Connect</title>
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
      <h2>Sofa Cleaning - Service Connect</h2>
      <p>Your sofa is one of the most used and loved spots in your home—but it also collects dust, stains, and allergens over time. At Service Connect, we offer expert sofa cleaning services that restore the comfort and appearance of your upholstered furniture.  </p>
      <img src="images/sofa cleaning pic.jpg" alt="Sofa Cleaning">
      <p>
         Using fabric-safe, eco-friendly products and modern cleaning techniques, we deep clean your sofas to remove dirt, odors, pet hair, and bacteria—without damaging the material. Whether it’s fabric, leather, or suede, our trained professionals ensure your sofa looks fresh, feels soft, and smells clean. Refresh your living space with Service Connect’s trusted sofa care.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="sofa_type" required>
          <option value="">Select Sofa Type</option>
          <option>Fabric Sofa</option>
          <option>Leather Sofa</option>
          <option>Recliner Sofa</option>
          <option>L-Shaped Sofa</option>
        </select>

        <select name="cleaning_type" required>
          <option value="">Select Cleaning Type</option>
          <option>Dry Cleaning</option>
          <option>Steam Cleaning</option>
          <option>Stain & Odor Removal</option>
        </select>

        <textarea name="details" rows="4" placeholder="Mention number of seats or special requests (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
