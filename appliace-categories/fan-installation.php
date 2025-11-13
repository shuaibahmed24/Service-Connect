<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fan Repair & Maintenance - Service Connect</title>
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
      <h2>Fan Repair & Maintenance - Service Connect</h2>
      <p>Need a new fan installed quickly and safely? Service Connect offers professional fan installation services for all types of ceiling, wall, and exhaust fans. </p>
      <img src="images/fan pic.jpg" alt="Fan Repair Service">
      <p>
        Our trained electricians ensure secure mounting, proper wiring, and smooth operation to keep your space cool and comfortable. Whether it’s a home, office, or shop, we handle fan installations with care and precision. Enjoy hassle-free service, on-time arrival, and affordable rates — all with the trusted quality of Service Connect.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="fan_type" required>
          <option value="">Select Fan Type</option>
          <option>Ceiling Fan</option>
          <option>Exhaust Fan</option>
          <option>Pedestal/Table Fan</option>
          <option>Wall Mounted Fan</option>
        </select>

        <select name="service_type" required>
          <option value="">Select Service</option>
          <option>Repair</option>
          <option>Cleaning</option>
          <option>Motor Replacement</option>
          <option>Installation</option>
        </select>

        <textarea name="issue" rows="4" placeholder="Describe the issue (if any)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
