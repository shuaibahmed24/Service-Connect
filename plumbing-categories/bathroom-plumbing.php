<?php
include "../config.php";  // <-- fixed path
if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $bathroom_issue = $_POST['bathroom_issue'];
    $service_type = $_POST['service_type'];
    $details = $_POST['details'];
    $preferred_time = $_POST['preferred_time'];

     $subcategory_id = 5; // You can define your own subcategory ID for Bathroom Plumbing

     $message = " Issue: $bathroom_issue\nService Type: $service_type\nDetails: $details\nPreferred Time: $preferred_time";


    $sql = "INSERT INTO  plumbing_bookings (name, phone, address, subcategory_id, message)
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
  <title>Bathroom Plumbing - Service Connect</title>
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
       <h2>Bathroom Plumbing - Service Connect</h2>
       <p>Service Connect offers expert bathroom plumbing services for all your installation, repair, and maintenance needs. From fixing leaking taps, showerheads, and flush tanks to installing bathtubs, geysers, and pipelines — our skilled plumbers handle it all with precision and care.  </p>
      <img src="images/bathroom plumbing pic.jpg" alt="Bathroom Plumbing">
      <p>
        We ensure clean, safe, and efficient plumbing solutions tailored to your bathroom's layout and usage. With quick response times, quality tools, and trusted professionals, we make your bathroom plumbing hassle-free and reliable. Book your service today and enjoy a worry-free experience!
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="issue_type" required>
          <option value="">Select Bathroom Plumbing Issue</option>
          <option>Tap Leakage</option>
          <option>Shower Installation/Repair</option>
          <option>Drain Clogging</option>
          <option>Water Pressure Problem</option>
          <option>Pipe Leakage</option>
          <option>Toilet Tank Repair</option>
        </select>

        <select name="urgency" required>
          <option value="">Service Type</option>
          <option>Emergency</option>
          <option>Standard Visit</option>
          <option>Maintenance Check</option>
        </select>

        <textarea name="details" rows="4" placeholder="Describe the issue (optional)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
