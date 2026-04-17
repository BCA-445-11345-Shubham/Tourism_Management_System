<?php
include "../config/db.php";
include "../includes/admin_auth.php";

if(!isset($_GET['id'])){
    header("Location: manage_tours.php");
    exit();
}

$tour_id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM tours WHERE tour_id=?");
$stmt->bind_param("i",$tour_id);
$stmt->execute();

header("Location: manage_tours.php");
exit();
?>
