<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Refrigerator & Deep Freezer Repair - Service Connect</title>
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
      <h2>Refrigerator & Deep Freezer Repair - Service Connect</h2>
      <p> A faulty refrigerator or deep freezer can disrupt your daily routine and lead to food spoilage. At Service Connect, we offer fast and reliable refrigerator and deep freezer repair services to get your appliances running smoothly again. </p>
      <img src="images/refrigerator pic.jpg" alt="Refrigerator and Freezer Repair">
      <p>
         Our skilled technicians are trained to handle all brands and models, diagnosing issues like cooling failure, gas leakage, unusual noises, or electrical faults with precision. We use genuine spare parts and modern tools to ensure long-lasting repairs at your doorstep. Whether it’s a minor fix or a major repair, trust Service Connect to restore the chill to your kitchen. 
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="appliance_type" required>
          <option value="">Select Appliance</option>
          <option>Single Door Refrigerator</option>
          <option>Double Door Refrigerator</option>
          <option>Side-by-Side Refrigerator</option>
          <option>Chest Deep Freezer</option>
          <option>Upright Freezer</option>
        </select>

        <select name="service_type" required>
          <option value="">Select Service</option>
          <option>Cooling Issue</option>
          <option>Compressor Problem</option>
          <option>Gas Refilling</option>
          <option>Water Leakage</option>
          <option>Thermostat Replacement</option>
          <option>General Maintenance</option>
        </select>

        <textarea name="issue" rows="4" placeholder="Describe the issue (if any)"></textarea>

        <input type="datetime-local" name="preferred_time" <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, i