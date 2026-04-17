<?php
include "../config/db.php";
include "../includes/admin_auth.php";

$result = $conn->query("
    SELECT c.*, u.name 
    FROM complaints c
    JOIN users u ON c.user_id = u.user_id
    ORDER BY c.complaint_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Complaints</title>

<link rel="stylesheet" href="../assets/css/admin_layout.css">
<link rel="stylesheet" href="../assets/css/manage_complaints.css">

</head>

<body>

<div class="admin-wrapper">

<?php include "sidebar.php"; ?>

<div class="main-content">

<h1>Manage Complaints</h1>

<div class="table-card">

<table>

<tr>
<th>ID</th>
<th>User</th>
<th>Message</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['message']; ?></td>

<td>

<?php if($row['status']=="Open"): ?>
<span class="status-open">Open</span>
<?php else: ?>
<span class="status-resolved">Resolved</span>
<?php endif; ?>

</td>

<td>

<?php if($row['status']=="Open"): ?>

<a href="resolve_complaint.php?id=<?php echo $row['complaint_id']; ?>" class="resolve-btn">
Resolve
</a>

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