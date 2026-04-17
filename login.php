<?php
include "config/db.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows==1){
        $user = $result->fetch_assoc();

    if(password_verify($password,$user['password'])){

    /* Allow admin without verification */

    if($user['role'] != 'admin' && $user['is_verified'] == 0){
        echo "Please verify your email before logging in.";
        exit();
    }

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role'] = $user['role'];

    if($user['role'] == "admin"){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: user/dashboard.php");
    }

    exit();
    }
    }

    //echo "Invalid Credentials";
    $error = "Invalid email or password";
}
?>

<?php include "includes/header.php"; ?>

<link rel="stylesheet" href="/tourism_management_system/assets/css/login.css">

<link rel="stylesheet" href="/tourism_management_system/assets/css/login.css">

<div class="login-page">

<div class="login-left">
    <div class="overlay">
        <h1>Tourism System</h1>
        <p>Discover amazing places around the world</p>
    </div>
</div>

<div class="login-right">

    <div class="login-card">

        <h2>Welcome Back</h2>
        <p class="login-subtitle">Login to continue your journey</p>

        <?php if(isset($error)): ?>
            <div class="login-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="login-btn">Login</button>

        </form>

        <p class="register-link">
            Don't have an account? <a href="register.php">Register</a>
        </p>

    </div>

</div>

</div>

<?php include "includes/footer.php"; ?>
