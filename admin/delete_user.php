<?php

include "../config/db.php";
include "../includes/admin_auth.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=? AND role='user'");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: manage_users.php");
exit();