<?php
include "../config/db.php";
include "../includes/admin_auth.php";

$id = $_GET['id'];

$stmt = $conn->prepare("UPDATE complaints SET status='Resolved' WHERE complaint_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: manage_complaints.php");
exit();
?>