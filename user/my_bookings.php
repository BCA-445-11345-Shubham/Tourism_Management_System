<?php
include "../config/db.php";
include "../includes/auth.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT b.*, t.title, t.location, t.price 
    FROM bookings b
    JOIN tours t ON b.tour_id = t.tour_id
    WHERE b.user_id=?
    ORDER BY b.booking_id DESC
");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<link rel="stylesheet" href="../assets/css/my_bookings.css">

<h2>My Bookings</h2>
<div class="table-card">
<table>
<tr>
    <th>ID</th>
    <th>Tour</th>
    <th>Location</th>
    <th>Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?php echo $row['booking_id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td>₹ <?php echo $row['price']; ?></td>
    <td>
    <span class="status-<?php echo strtolower($row['status']); ?>">
        <?php echo $row['status']; ?>
    </span>
</td>
    <td>

    <?php if($row['status']=="Approved"): ?>
        <a href="ticket.php?id=<?php echo $row['booking_id']; ?>" class="btn">View Ticket</a>
        <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" class="reject-btn">Cancel</a>

    <?php elseif($row['status']=="Pending"): ?>
        <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" class="reject-btn">Cancel</a>

    <?php else: ?>
        ---
    <?php endif; ?>

    </td>

</tr>

<?php endwhile; ?>

</table>
</div>
<?php include "../includes/footer.php"; ?>
