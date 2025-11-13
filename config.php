<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "service_connect"; // Change to your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
