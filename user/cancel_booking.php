<?php
include "../config/db.php";
include "../includes/auth.php";

if(!isset($_GET['id'])){
    header("Location: my_bookings.php");
    exit();
}

$booking_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify ownership + status
$stmt = $conn->prepare("SELECT status FROM bookings WHERE booking_id=? AND user_id=?");
$stmt->bind_param("ii",$booking_id,$user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: my_bookings.php");
    exit();
}

$data = $result->fetch_assoc();

if($data['status'] == "Pending" || $data['status'] == "Approved"){

    $update = $conn->prepare("UPDATE bookings SET status='Cancelled' WHERE booking_id=?");
    $update->bind_param("i",$booking_id);
    $update->execute();
}

header("Location: my_bookings.php");
exit();
?>
