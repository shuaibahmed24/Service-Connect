<?php
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $geyser_type = $_POST['geyser_type'] ?? '';     // matches form field
    $service_type = $_POST['service_type'] ?? '';   // matches form field
    $issue = $_POST['issue'] ?? '';                 // matches form field
    $preferred_time = $_POST['preferred_time'] ?? '';

    $subcategory_id = 5; // Geyser Installation

    // Combine all info into a single message
    $message = "Geyser Type: $geyser_type\nService Type: $service_type\nIssue: $issue\nPreferred Time: $preferred_time";

    $sql = "INSERT INTO plumbing_bookings (name, phone, address, subcategory_id, message)
            VALUES ('$name', '$phone', '$address', $subcategory_id, '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Service request submitted successfully!');</script>";
    } else {
        echo "<script>alert('❌ Error: " . $conn->error . "');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Geyser Installation & Repair - Service Connect</title>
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
      <h2>Geyser Installation & Repair - Service Connect</h2>
      <p>At Service Connect, we offer reliable Geyser Installation & Repair services to ensure your hot water systems run smoothly year-round.</p>
      <img src="images/Geyser-Repair pic.jpg" alt="Geyser Installation & Repair">
       <p> Our skilled professionals handle all types of geysers with precision—whether its a new installation or fixing leaks, heating issues, or faulty thermostats.
         Book with us for quick, affordable, and hassle-free service right at your doorstep.
        </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="geyser_type" required>
          <option value="">Select Geyser Type</option>
          <option>Electric Geyser</option>
          <option>Gas Geyser</option>
          <option>Instant Geyser</option>
          <option>Storage Geyser</option>
        </select>

        <select name="service_type" required>
          <option value="">Select Service</option>
          <option>New Installation</option>
          <option>Water Leakage</option>
          <option>No Heating</option>
          <option>Gas Ignition Problem</option>
          <option>General Maintenance</option>
        </select>

        <textarea name="issue" rows="4" placeholder="Describe the issue (if any)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
