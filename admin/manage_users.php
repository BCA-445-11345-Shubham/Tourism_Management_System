<?php
include "../config/db.php";
include "../includes/admin_auth.php";

/* Search */

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

/* Query */

$stmt = $conn->prepare("
    SELECT * 
    FROM users 
    WHERE role='user' 
    AND (name LIKE ? OR email LIKE ?)
    ORDER BY user_id DESC
");

$like = "%$search%";

$stmt->bind_param("ss",$like,$like);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>

    <link rel="stylesheet" href="../assets/css/admin_layout.css">
    <link rel="stylesheet" href="../assets/css/manage_users.css">

</head>

<body>

<div class="admin-wrapper">

<?php include "sidebar.php"; ?>

<div class="main-content">

<h1>Manage Users</h1>
<form method="GET" class="search-box">

<input 
type="text" 
name="search" 
placeholder="Search by name or email"
value="<?php echo $search; ?>"
>

<button type="submit">Search</button>

</form>
<div class="table-card">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<?php if($row['is_verified']==1): ?>

<span class="status-verified">Verified</span>

<?php else: ?>

<span class="status-not">Not Verified</span>

<?php endif; ?>

</td>

<td>

<a href="delete_user.php?id=<?php echo $row['user_id']; ?>" 
class="reject-btn"
onclick="return confirm('Delete this user?');">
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