<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pest Control - Service Connect</title>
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
      <h2>Pest Control - Service Connect</h2>
      <p>Pests like cockroaches, termites, ants, and rodents can pose serious health risks and damage your property if not treated promptly. At Service Connect, we offer reliable and effective pest control services to protect your home or workplace from unwanted intruders. </p>
      <img src="images/pest control pic.jpg" alt="Pest Control Service">
      <p>
        Our trained experts use safe, government-approved chemicals and advanced techniques to eliminate pests from the source—ensuring long-lasting results. Whether it’s a one-time treatment or regular pest management, we customize our services to suit your space and needs. Trust Service Connect for a pest-free, safe, and healthy environment.


      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="pest_type" required>
          <option value="">Select Pest Type</option>
          <option>Cockroach</option>
          <option>Termite</option>
          <option>Bed Bugs</option>
          <option>Ants</option>
          <option>Rodents</option>
          <option>Mosquitoes</option>
          <option>Other</option>
        </select>

        <select name="service_area" required>
          <option value="">Select Area</option>
          <option>Home</option>
          <option>Office</option>
          <option>Warehouse</option>
          <option>Restaurant</option>
        </select>

        <textarea name="details" rows="4" placeholder="Additional details or area to cover (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
