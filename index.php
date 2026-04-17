<?php
include "config/db.php";
include "includes/header.php";

$result = $conn->query("SELECT * FROM tours ORDER BY tour_id DESC");
?>

<link rel="stylesheet" href="assets/css/index.css">

<div class="hero">
    <div class="hero-content">
        <h1>Explore Amazing Tours</h1>
        <p>Find the perfect destination for your next adventure</p>
    </div>
</div>

<div class="tour-grid">

<?php while($row = $result->fetch_assoc()): ?>

    <div class="tour-card">
        <img src="assets/images/tours/<?php echo $row['image']; ?>">

        <h3><?php echo $row['title']; ?></h3>

        <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
        <p><strong>Duration:</strong> <?php echo $row['duration']; ?></p>
        <p><strong>Price:</strong> ₹ <?php echo $row['price']; ?></p>

        <?php if(isset($_SESSION['user_id']) && $_SESSION['role']=='user'): ?>

            <a href="user/book_tour.php?id=<?php echo $row['tour_id']; ?>" class="btn">
                Book Now
            </a>

        <?php else: ?>

            <a href="login.php" class="btn">
                Login to Book
            </a>

        <?php endif; ?>

    </div>

<?php endwhile; ?>

</div>

<?php include "includes/footer.php"; ?>