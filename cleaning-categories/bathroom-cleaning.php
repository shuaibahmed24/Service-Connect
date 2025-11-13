<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bathroom Cleaning - Service Connect</title>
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
      <h2>Bathroom Cleaning - Service Connect</h2>
      <p>A clean bathroom is essential for maintaining hygiene and preventing germs and bacteria buildup. At Service Connect, we offer professional bathroom cleaning services that ensure every corner of your bathroom—from tiles to taps, mirrors to drains—is thoroughly cleaned and sanitized. </p>
      <img src="images/bathroom cleaning pic.jpg" alt="Bathroom Cleaning">
      <p>
        Our expert cleaners use high-quality disinfectants and eco-friendly products to remove stubborn stains, soap scum, mold, and mildew. Whether it's a deep clean or regular maintenance, our goal is to leave your bathroom sparkling clean, fresh-smelling, and safe for your family. Book now for a germ-free, gleaming bathroom experience with Service Connect.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="bathroom_count" required>
          <option value="">Select Number of Bathrooms</option>
          <option>1 Bathroom</option>
          <option>2 Bathrooms</option>
          <option>3 Bathrooms</option>
          <option>More than 3</option>
        </select>

        <select name="cleaning_type" required>
          <option value="">Cleaning Type</option>
          <option>Standard Deep Clean</option>
          <option>Hard Stain Removal</option>
          <option>Disinfection & Sanitization</option>
        </select>

        <textarea name="details" rows="4" placeholder="Additional notes (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
