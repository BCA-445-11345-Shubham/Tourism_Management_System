<?php
include "../config/db.php";
include "../includes/admin_auth.php";

if(!isset($_GET['id'])){
    header("Location: manage_tours.php");
    exit();
}

$tour_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM tours WHERE tour_id=?");
$stmt->bind_param("i",$tour_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: manage_tours.php");
    exit();
}

$tour = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    /* Check if new image is uploaded */

    if(!empty($_FILES['image']['name'])){

        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $upload_path = "../assets/images/tours/" . $image_name;

        move_uploaded_file($tmp_name, $upload_path);

        /* Update with image */

        $update = $conn->prepare("
            UPDATE tours 
            SET title=?, description=?, location=?, price=?, duration=?, image=? 
            WHERE tour_id=?
        ");

        $update->bind_param("sssissi",$title,$description,$location,$price,$duration,$image_name,$tour_id);

    } else {

        /* Update without changing image */

        $update = $conn->prepare("
            UPDATE tours 
            SET title=?, description=?, location=?, price=?, duration=? 
            WHERE tour_id=?
        ");

        $update->bind_param("sssisi",$title,$description,$location,$price,$duration,$tour_id);
    }

    $update->execute();

    header("Location: manage_tours.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tour</title>
    <link rel="stylesheet" href="../assets/css/admin_layout.css">
    <link rel="stylesheet" href="../assets/css/manage_tours.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Edit Tour</h1>

<div class="form-card">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Tour Title</label>
<input type="text" name="title" 
value="<?php echo $tour['title']; ?>" 
pattern="[A-Za-z ]+"
title="Only letters and spaces allowed"
onkeypress="return onlyLetters(event)"
required>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" required><?php echo $tour['description']; ?></textarea>
</div>

<div class="form-group">
<label>Location</label>
<input type="text" name="location" 
value="<?php echo $tour['location']; ?>" 
pattern="[A-Za-z ]+"
title="Only letters and spaces allowed"
onkeypress="return onlyLetters(event)"
required>
</div>

<div class="form-group">
<label>Price</label>
<input type="number" name="price" value="<?php echo $tour['price']; ?>" min="1" required>
</div>

<div class="form-group">
<label>Duration</label>
<input type="text" name="duration" value="<?php echo $tour['duration']; ?>" min="1" required>
</div>

<div class="form-group">
<label>Current Image</label><br>
<img src="../assets/images/tours/<?php echo $tour['image']; ?>" width="120">
</div>

<div class="form-group">
<label>Change Image</label>
<input type="file" name="image">
</div>

<button class="submit-btn">Update Tour</button>

</form>

</div>
</div>

</div>

</body>
</html>
