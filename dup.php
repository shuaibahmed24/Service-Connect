?php
include "../config.php";  // <-- your DB connection file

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
    $sql = "INSERT INTO home_appliance_repair (name, phone, address, appliance_type, issue_details, urgency) 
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
