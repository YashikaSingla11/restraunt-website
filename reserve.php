<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $guests = $_POST['guests'];
  $date = $_POST['date'];
  $time = $_POST['time'];

  $sql = "INSERT INTO reservations (name, email, phone, guests, date, time)
          VALUES ('$name', '$email', '$phone', '$guests', '$date', '$time')";
  
  if ($conn->query($sql) === TRUE) {
    echo "Reservation made successfully!";
  } else {
    echo "Error: " . $conn->error;
  }
}
$conn->close();
?>
