<?php
include "../config/db.php";
include "../includes/admin_auth.php";

$result = $conn->query("SELECT * FROM tours ORDER BY tour_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Tours</title>
    <link rel="stylesheet" href="../assets/css/admin_layout.css">
    <link rel="stylesheet" href="../assets/css/manage_tours.css">
</head>
<body>

<div class="admin-wrapper">

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <h1>Manage Tours</h1>
        <a href="add_tour.php" class="add-btn">+ Add Tour</a>
        <div class="table-card">

        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Location</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Action</th>

            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['tour_id']; ?></td>
                <td>
                    <img src="../assets/images/tours/<?php echo $row['image']; ?>" width="80">
                </td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td>₹ <?php echo $row['price']; ?></td>
                <td><?php echo $row['duration']; ?></td>
                <td>
                    <a href="edit_tour.php?id=<?php echo $row['tour_id']; ?>" class="approve-btn">Edit</a>
                    <a href="delete_tour.php?id=<?php echo $row['tour_id']; ?>" 
                            class="reject-btn"
                            onclick="return confirm('Are you sure you want to delete this tour?');">
                            Delete
                                </a>
                </td>

            </tr>
            <?php endwhile; ?>
        </table>
        </div>
    </div>

</div>

</body>
</html>
