<?php
include "../config/db.php";
include "../includes/auth.php";

$user_id = $_SESSION['user_id'];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO complaints (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is",$user_id,$message);
    $stmt->execute();

    header("Location: complaint.php");
    exit();
}

include "../includes/header.php";
?>

<link rel="stylesheet" href="../assets/css/complaint.css">

<h2>Submit Complaint</h2>
<div class="form-card">

<form method="POST">
    <textarea name="message" placeholder="Write your complaint here..." required></textarea>
    <br><br>
    <button class="btn">Submit Complaint</button>
</form>
</div>
<hr><br>
<h3>My Complaints</h3>
<div class="table-card">
<?php
$stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id=? ORDER BY complaint_id DESC");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<table>
<tr>
    <th>ID</th>
    <th>Message</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['complaint_id']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td>
<span class="status-<?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php include "../includes/footer.php"; ?>
