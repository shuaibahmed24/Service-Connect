<?php
include "../config.php";  // <-- fixed path
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $tank_issue = $_POST['tank_issue'];
    $urgency = $_POST['urgency'];
    $details = $_POST['details'];
    $preferred_time = $_POST['preferred_time'];

    $subcategory_id = 5; // Water Tank Repair

    $message = "Issue: $tank_issue\nUrgency: $urgency\nDetails: $details\nPreferred Time: $preferred_time";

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
  <title>Water Tank Repair - Service Connect</title>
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
      <h2>Water Tank Repair & Maintenance</h2>
      <p>Service Connect provides expert water tank repair services to fix leaks, cracks, and blockages with precision and care. Whether it’s an overhead or underground tank, our professionals handle all types of repairs to ensure a clean and steady water supply. </p>
      <img src="images/water tank pic.jpg" alt="Water Tank Repair">
      <p>
        We use quality materials and advanced techniques to restore your tank’s strength and prevent future damage. With quick response, affordable rates, and skilled service, trust Service Connect for reliable water tank repair at your home or business.
      </p>
    </div>


    <!-- Right: Booking Form -->
    <form action="" method="POST" style="min-width: 400px;">
      <h3>Book Your Service</h3>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="tel" name="phone" placeholder="Phone Number" required>
      <input type="text" name="address" placeholder="Address / Location" required>
      
      <select name="tank_issue" required>
        <option value="">Select Tank Issue</option>
        <option>Leakage / Cracks</option>
        <option>Cleaning Required</option>
        <option>Float Valve Problem</option>
        <option>Pipe Connection Issue</option>
        <option>Motor Not Pumping to Tank</option>
        <option>New Tank Installation</option>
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

</body>
</html>
