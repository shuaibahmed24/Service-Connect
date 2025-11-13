<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "service_connect";

// Create connection
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (
    isset($_POST['name']) &&
    isset($_POST['phone']) &&
    isset($_POST['service']) &&
    isset($_POST['city']) &&
    isset($_POST['address'])
) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $sql = "INSERT INTO bookings (name, phone, service, city, address) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $phone, $service, $city, $address);

    if ($stmt->execute()) {
        echo "<h2>Thank you! Your booking has been submitted.</h2>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error: Missing form fields.";
}

$conn->close();
?>
