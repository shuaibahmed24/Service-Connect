<?php
// Database connection
$servername = "localhost";
$username = "root"; // default XAMPP username
$password = ""; // default XAMPP password (empty)
$dbname = "appliance_repair"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data safely
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $appliance_type = "AC Installation & Repair"; // fixed category name
    $issue_details = $_POST['issue_details'] ?? '';
    $urgency = $_POST['urgency'] ?? '';

    // Prepare SQL query
    $sql = "INSERT INTO appliance_repair (name, phone, address, appliance_type, issue_details, urgency) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $phone, $address, $appliance_type, $issue_details, $urgency);

    if ($stmt->execute()) {
        echo "<h3>Booking submitted successfully!</h3>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

    
    

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AC Installation & Repair - Service Connect</title>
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
      <h2>AC Installation & Repair - Service Connect</h2>
      <p>Stay cool and comfortable with Service Connect’s expert AC installation and repair services. Whether you need a new air conditioner installed or your existing unit repaired, our skilled technicians ensure efficient, safe, and reliable service.</p>
      <img src="images/AC.jpg" alt="AC Service">
      <p>
        We handle all major AC brands and types, offering solutions for cooling issues, gas refilling, water leakage, and low performance. Using advanced tools and quality parts, we guarantee long-lasting performance and customer satisfaction. Book your AC service today with Service Connect — your trusted home comfort partner.
      </p>
    </div>

    <!-- Right: Booking Form -->
    <div class="form-box">
      <h3>Book Your Service</h3>
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="tel" name="phone" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address / Location" required>
        
        <select name="ac_type" required>
          <option value="">Select AC Type</option>
          <option>Split AC</option>
          <option>Window AC</option>
          <option>Inverter AC</option>
        </select>

        <select name="service_type" required>
          <option value="">Select Service</option>
          <option>Installation</option>
          <option>Repair</option>
          <option>Gas Refill</option>
          <option>Maintenance</option>
        </select>

        <textarea name="issue" rows="4" placeholder="Describe the issue (if any)"></textarea>

        <input type="datetime-local" name="preferred_time" required>

        <button type="submit">Submit Request</button>
      </form>
    </div>
  </div>

</body>
</html>
