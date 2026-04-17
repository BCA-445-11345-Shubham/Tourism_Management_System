<?php
include "../config/db.php";
include "../includes/auth.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];

$booking_result = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE user_id=?");
$booking_result->bind_param("i",$user_id);
$booking_result->execute();
$total_bookings = $booking_result->get_result()->fetch_assoc()['total'];
?>

<link rel="stylesheet" href="/tourism_management_system/assets/css/user_dashboard.css">

<h2 class="dashboard-title">User Dashboard</h2>

<div class="stats-card">
    <h3>Total Bookings</h3>
    <p><?php echo $total_bookings; ?></p>
</div>

<div class="dashboard-grid">

    <div class="dashboard-card blue">
        <div class="card-icon">✈</div>
        <h3>Book a Tour</h3>
        <p>Explore exciting travel destinations</p>
        <a href="../index.php" class="btn">Explore Tours</a>
    </div>

    <div class="dashboard-card green">
        <div class="card-icon">📋</div>
        <h3>My Bookings</h3>
        <p>View your current and past bookings</p>
        <a href="my_bookings.php" class="btn">View Bookings</a>
    </div>

    <div class="dashboard-card orange">
        <div class="card-icon">⚠</div>
        <h3>Complaints</h3>
        <p>Submit or track your complaints</p>
        <a href="complaint.php" class="btn">Manage Complaints</a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
