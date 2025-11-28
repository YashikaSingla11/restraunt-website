<?php
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = "";
$dbname = "restaurant_db";
$port = 3307; 
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
