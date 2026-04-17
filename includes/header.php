<!-- <?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tourism Management System</title>
    <link rel="stylesheet" href="/tourism_management_system/assets/css/global.css">
</head>
<body>

<div class="navbar">
    <div><strong>Tourism System</strong></div>
    <div>
        <a href="/tourism_management_system/index.php">Home</a>

        <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
            <a href="/tourism_management_system/admin/dashboard.php">Admin</a>
        <?php elseif(isset($_SESSION['user_id'])): ?>
            <a href="/tourism_management_system/user/dashboard.php">Dashboard</a>
        <?php endif; ?>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/tourism_management_system/logout.php">Logout</a>
        <?php else: ?>
            <a href="/tourism_management_system/login.php">Login</a>
            <a href="/tourism_management_system/register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container"> -->

<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tourism Management System</title>
    <link rel="stylesheet" href="/tourism_management_system/assets/css/global.css">
</head>
<body>

<div class="navbar">

    <div><strong>Tourism System</strong></div>

    <div>

        <a href="/tourism_management_system/index.php">Home</a>

        <a href="/tourism_management_system/about.php">About</a>
        <a href="/tourism_management_system/contact.php">Contact</a>

        <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
            <a href="/tourism_management_system/admin/dashboard.php">Admin</a>
        <?php elseif(isset($_SESSION['user_id'])): ?>
            <a href="/tourism_management_system/user/dashboard.php">Dashboard</a>
        <?php endif; ?>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/tourism_management_system/logout.php">Logout</a>
        <?php else: ?>
            <a href="/tourism_management_system/login.php">Login</a>
            <a href="/tourism_management_system/register.php">Register</a>
        <?php endif; ?>

    </div>

</div>

<div class="container">