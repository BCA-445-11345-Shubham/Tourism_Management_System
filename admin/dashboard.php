<?php
include "../config/db.php";
include "../includes/admin_auth.php";

// Stats
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")
                    ->fetch_assoc()['total'];

$total_tours = $conn->query("SELECT COUNT(*) as total FROM tours")
                    ->fetch_assoc()['total'];

$total_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")
                    ->fetch_assoc()['total'];

$approved_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Approved'")
                    ->fetch_assoc()['total'];

$cancelled_bookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Cancelled'")
                    ->fetch_assoc()['total'];

$total_revenue = $conn->query("
    SELECT SUM(t.price) as total
    FROM bookings b
    JOIN tours t ON b.tour_id = t.tour_id
    WHERE b.status='Approved'
")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin_layout.css">
</head>
<body>

<div class="admin-wrapper">

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <h1>Dashboard</h1>

       <div class="dashboard-cards">

    <div class="admin-card blue">
        <h3>Total Users</h3>
        <p><?php echo $total_users; ?></p>
    </div>

    <div class="admin-card purple">
        <h3>Total Tours</h3>
        <p><?php echo $total_tours; ?></p>
    </div>

    <div class="admin-card green">
        <h3>Total Bookings</h3>
        <p><?php echo $total_bookings; ?></p>
    </div>

    <div class="admin-card teal">
        <h3>Approved</h3>
        <p><?php echo $approved_bookings; ?></p>
    </div>

    <div class="admin-card red">
        <h3>Cancelled</h3>
        <p><?php echo $cancelled_bookings; ?></p>
    </div>

    <div class="admin-card orange">
        <h3>Total Revenue</h3>
        <p>₹ <?php echo $total_revenue; ?></p>
    </div>

    </div>
    </div>

</div>

</body>
</html>
