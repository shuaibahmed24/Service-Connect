<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Water Tank Cleaning - Service Connect</title>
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
      <h2>Water Tank Cleaning - Service Connect</h2>
      <p>Clean water begins with a clean tank. Over time, water tanks accumulate dirt, algae, bacteria, and other harmful contaminants that can affect your health. At Service Connect, we provide professional water tank cleaning services to ensure your stored water remains pure and safe. </p>
      <img src="images/water tank cleaning pic.jpg" alt="Water Tank Cleaning">
      <p>
         Our trained technicians follow a thorough multi-step process—draining, scrubbing, disinfecting, and rinsing—using non-toxic, eco-friendly solutions and modern equipment. Whether it’s an overhead or underground tank, we guarantee a deep clean that meets hygiene standards. Keep your water supply clean and your family safe with Service Connect.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="tank_type" required>
          <option value="">Select Tank Type</option>
          <option>Overhead Tank</option>
          <option>Underground Tank</option>
          <option>Plastic Tank</option>
          <option>Cement Tank</option>
        </select>

        <select name="tank_capacity" required>
          <option value="">Select Tank Capacity</option>
          <option>Up to 500 Liters</option>
          <option>500 - 1000 Liters</option>
          <option>1000 - 2000 Liters</option>
          <option>Above 2000 Liters</option>
        </select>

        <textarea name="details" rows="4" placeholder="Additional notes (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
