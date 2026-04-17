<?php

include "config/db.php";

$token = $_GET['token'];

$stmt = $conn->prepare("
UPDATE users
SET is_verified = 1
WHERE verification_token = ?
");

$stmt->bind_param("s",$token);
$stmt->execute();

echo "Email verified successfully. You can now login.";