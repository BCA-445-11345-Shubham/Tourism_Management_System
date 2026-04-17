<?php
include "../config/db.php";
include "../includes/admin_auth.php";

if(!isset($_GET['id'])){
    header("Location: manage_complaints.php");
    exit();
}

$complaint_id = $_GET['id'];

$stmt = $conn->prepare("UPDATE complaints SET status='Resolved' WHERE complaint_id=?");
$stmt->bind_param("i",$complaint_id);
$stmt->execute();

header("Location: manage_complaints.php");
exit();
?>
