<?php
include "../config/db.php";
include "../includes/admin_auth.php";

$search = $_GET['search'] ?? '';

$sql = "
SELECT b.*, u.name, t.title, t.price
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN tours t ON b.tour_id = t.tour_id
";

if($search){
    $sql .= " WHERE u.name LIKE '%$search%' OR t.title LIKE '%$search%'";
}

$sql .= " ORDER BY b.booking_id DESC";

$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/admin_layout.css">
    <link rel="stylesheet" href="../assets/css/manage_bookings.css">
</head>
<body>

<div class="admin-wrapper">

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <h1>Manage Bookings</h1>
        <form method="GET" class="search-form">

<input type="text" name="search" placeholder="Search by user or tour"
value="<?php echo $_GET['search'] ?? ''; ?>">

<button type="submit">Search</button>

</form>
        <div class="table-card">

        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Tour</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td>₹ <?php echo $row['price']; ?></td>
                <td>
                    <span class="status-<?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if($row['status']=="Pending"): ?>
                        <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&action=approve" class="approve-btn">Approve</a>
                        <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&action=reject" class="reject-btn">Reject</a>
                    <?php else: ?>
                        ---
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
        </div>
    </div>

</div>

</body>
</html>
