<?php
include "../config/db.php";
include "../includes/admin_auth.php";

if(!isset($_GET['id']) || !isset($_GET['action'])){
    header("Location: manage_bookings.php");
    exit();
}

$booking_id = $_GET['id'];
$action = $_GET['action'];

// if($action == "approve"){
//     $status = "Approved";
// } elseif($action == "reject"){
//     $status = "Rejected";
// } else {
//     header("Location: manage_bookings.php");
//     exit();
// }

// $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
// $stmt->bind_param("si",$status,$booking_id);
// $stmt->execute();

if($action == "approve"){

    $status = "Approved";

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
    $stmt->bind_param("si",$status,$booking_id);
    $stmt->execute();

    // Get tour price
    $price_query = $conn->prepare("
        SELECT t.price 
        FROM bookings b
        JOIN tours t ON b.tour_id = t.tour_id
        WHERE b.booking_id=?
    ");
    $price_query->bind_param("i",$booking_id);
    $price_query->execute();
    $price = $price_query->get_result()->fetch_assoc()['price'];

    // Insert payment
    $payment_stmt = $conn->prepare("
        INSERT INTO payments (booking_id, amount, payment_status)
        VALUES (?, ?, 'Confirmed')
    ");
    $payment_stmt->bind_param("id",$booking_id,$price);
    $payment_stmt->execute();

    $ticket_stmt = $conn->prepare("
    INSERT INTO tickets (booking_id) VALUES (?)");
    $ticket_stmt->bind_param("i",$booking_id);
    $ticket_stmt->execute();

}


header("Location: manage_bookings.php");
exit();
?>
