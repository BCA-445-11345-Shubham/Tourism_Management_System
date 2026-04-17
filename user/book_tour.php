<?php
include "../config/db.php";
include "../includes/auth.php";

if(!isset($_GET['id'])){
    header("Location: ../index.php");
    exit();
}

$tour_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if tour exists
$check_tour = $conn->prepare("SELECT * FROM tours WHERE tour_id=?");
$check_tour->bind_param("i",$tour_id);
$check_tour->execute();
$tour_result = $check_tour->get_result();

if($tour_result->num_rows == 0){
    header("Location: ../index.php");
    exit();
}

$tour = $tour_result->fetch_assoc();

// Check duplicate booking
$check_booking = $conn->prepare("SELECT * FROM bookings WHERE user_id=? AND tour_id=? AND status!='Cancelled'");
$check_booking->bind_param("ii",$user_id,$tour_id);
$check_booking->execute();
$existing = $check_booking->get_result();

if($existing->num_rows > 0){
    echo "You have already booked this tour.";
    exit();
}

// Insert booking
$stmt = $conn->prepare("INSERT INTO bookings (user_id,tour_id,payment_mode) VALUES (?,?, 'Cash')");
$stmt->bind_param("ii",$user_id,$tour_id);

if($stmt->execute()){
    header("Location: my_bookings.php");
    exit();
} else {
    echo "Booking failed.";
}
?>
