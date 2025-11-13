<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Glass Cleaning - Service Connect</title>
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
      <h2>Glass Cleaning - Service Connect</h2>
      <p>Crystal-clear glass adds beauty and brightness to any space—but it requires expert care to stay spotless. At Service Connect, our professional glass cleaning services ensure streak-free, gleaming windows, mirrors, glass doors, and partitions. </p>
      <img src="images/glass cleaning pic.jpg" alt="Glass Cleaning">
      <p>
        We use high-quality, non-abrasive cleaning solutions and the right tools to remove smudges, dust, water stains, and fingerprints without leaving scratches or marks. Whether for homes, offices, or commercial buildings, our trained staff guarantees a sparkling finish that enhances your view and your surroundings. Choose Service Connect for safe, efficient, and flawless glass cleaning.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="glass_type" required>
          <option value="">Select Glass Type</option>
          <option>Windows</option>
          <option>Glass Doors</option>
          <option>Office Glass Partitions</option>
          <option>Mirrors</option>
          <option>Skylight or Exterior Glass</option>
        </select>

        <select name="building_floor" required>
          <option value="">Cleaning Height</option>
          <option>Ground Floor</option>
          <option>1st – 3rd Floor</option>
          <option>Above 3rd Floor (Special Equipment)</option>
        </select>

        <textarea name="details" rows="4" placeholder="Any special instructions or size details (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
