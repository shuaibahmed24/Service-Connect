<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>UPS Installation & Repair - Service Connect</title>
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
      <h2>UPS Installation & Repair - Service Connect</h2>
      <p> Ensure uninterrupted power supply with Service Connect’s expert UPS installation and repair services. Whether you need a new UPS system installed or your existing one repaired, our skilled electricians provide safe, efficient, and reliable solutions. </p>
      <img src="images/ups repair pic.jpg" alt="UPS Repair Services">
      <p>
         From battery replacement and wiring issues to power failure troubleshooting, we handle all major UPS brands and models with care. Get fast response, quality workmanship, and long-lasting performance.Trust Service Connect for all your UPS service needs at home or office.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="ups_issue" required>
          <option value="">Select UPS Issue</option>
          <option>New UPS Installation</option>
          <option>Battery Replacement</option>
          <option>Wiring Fault</option>
          <option>UPS Not Turning On</option>
          <option>Overheating / Noise</option>
          <option>General Repair & Maintenance</option>
        </select>

        <select name="urgency" required>
          <option value="">Service Type</option>
          <option>Emergency</option>
          <option>Standard Visit</option>
          <option>Routine Maintenance</option>
        </select>

        <textarea name="details" rows="4" placeholder="Describe the issue (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
