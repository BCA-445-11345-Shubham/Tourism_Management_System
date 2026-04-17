<?php

include "../config/db.php";
include "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$tour_id = $_GET['tour_id'];

$stmt = $conn->prepare("INSERT INTO bookings(user_id,tour_id,status) VALUES(?,?, 'Pending')");
$stmt->bind_param("ii",$user_id,$tour_id);
$stmt->execute();

echo "Payment Successful! Booking Created.";

echo "<br><a href='my_bookings.php'>View My Bookings</a>";

?>