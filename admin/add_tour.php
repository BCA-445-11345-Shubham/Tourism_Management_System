<?php
include "../config/db.php";
include "../includes/admin_auth.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_path = "../assets/images/tours/" . $image_name;

    move_uploaded_file($image_tmp, $upload_path);

    $stmt = $conn->prepare("INSERT INTO tours (title,description,location,price,duration,image) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssiss",$title,$description,$location,$price,$duration,$image_name);
    $stmt->execute();

    header("Location: manage_tours.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Tour</title>

    <link rel="stylesheet" href="../assets/css/admin_layout.css">
    <link rel="stylesheet" href="../assets/css/manage_tours.css">

</head>
<body>

<div class="admin-wrapper">

    <?php include "sidebar.php"; ?>

    <div class="main-content">

        <h1>Add New Tour</h1>

        <div class="form-card">

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Tour Title</label>
                    <input type="text" name="title" placeholder="Tour Title"
                        pattern="[A-Za-z ]+"
                        title="Only letters and spaces allowed"
                        required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" pattern="[A-Za-z ]+"
                        title="Only letters and spaces allowed" required></textarea>
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" placeholder="Location"
pattern="[A-Za-z ]+"
title="Only letters and spaces allowed"
required>
                </div>

                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" min="1" required>
                </div>

                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" min="1" required>
                </div>

                <div class="form-group">
                    <label>Tour Image</label>
                    <input type="file" name="image" required>
                </div>

                <button class="submit-btn">Add Tour</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>