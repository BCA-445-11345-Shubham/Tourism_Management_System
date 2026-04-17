<?php
include "config/db.php";
include "includes/header.php";
require "includes/send_verification.php";

$message = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$token = bin2hex(random_bytes(32));

/* Check if email exists */

$check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
$check->bind_param("s",$email);
$check->execute();
$check->store_result();

if($check->num_rows > 0){

$message = "Email already registered. <a href='login.php'>Login here</a>";

}else{

$stmt = $conn->prepare("INSERT INTO users(name,email,password,verification_token,is_verified,role) VALUES(?,?,?,?,0,'user')");
$stmt->bind_param("ssss",$name,$email,$password,$token);
$stmt->execute();

/* Send verification email */

sendVerificationEmail($email,$token);

$message = "Verification email sent. Please check your email.";

}

}
?>

<link rel="stylesheet" href="assets/css/register.css">

<div class="register-page">

    <div class="register-left">
        <h1>Explore The World</h1>
        <p>Join our tourism platform and discover amazing destinations.</p>
    </div>

    <div class="register-right">

        <div class="register-card">

            <h2>Create Account</h2>

            <?php if($message!=""): ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <form method="POST">

                <input type="text" name="name" placeholder="Full Name" required>

                <input type="email" name="email" placeholder="Email Address" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Create Account</button>

            </form>

            <p class="login-link">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </div>

    </div>

</div>
<?php include "includes/footer.php"; ?>