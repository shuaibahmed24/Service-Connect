<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mattress Cleaning - Service Connect</title>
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
      <h2>Mattress Cleaning - Service Connect</h2>
      <p>Your mattress may look clean, but it can harbor dust mites, dead skin, sweat, and allergens that affect your sleep and health. At Service Connect, our mattress cleaning services are designed to deep-clean and sanitize your mattress, ensuring a healthier sleeping environment.  </p>
      <img src="images/matress cleaning pic.jpg" alt="Mattress Cleaning">
      <p>
         We use advanced vacuuming, steam cleaning, and eco-friendly disinfectants to remove dirt, stains, bacteria, and odors—without damaging the fabric. Whether it's a routine clean or allergy-related care, our expert service helps you sleep better on a fresh, hygienic mattress. Experience restful nights with Service Connect.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="mattress_size" required>
          <option value="">Select Mattress Size</option>
          <option>Single</option>
          <option>Double</option>
          <option>Queen</option>
          <option>King</option>
          <option>Custom Size</option>
        </select>

        <select name="service_type" required>
          <option value="">Select Service Type</option>
          <option>Dry Cleaning</option>
          <option>Steam Cleaning</option>
          <option>Stain & Odor Removal</option>
        </select>

        <textarea name="details" rows="4" placeholder="Any special instructions (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
