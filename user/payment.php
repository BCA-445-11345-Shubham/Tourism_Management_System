<?php

include "../config/db.php";
include "../includes/auth.php";

$tour_id = $_GET['tour_id'];

$stmt = $conn->prepare("SELECT * FROM tours WHERE tour_id=?");
$stmt->bind_param("i",$tour_id);
$stmt->execute();

$tour = $stmt->get_result()->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>
<title>Payment</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>

<h2>Confirm Payment</h2>

<p>Tour: <?php echo $tour['title']; ?></p>
<p>Price: ₹<?php echo $tour['price']; ?></p>

<button id="pay-btn">Pay Now</button>

<script>

var options = {

"key": "rzp_test_xxxxxxxxx",  // replace with your key

"amount": "<?php echo $tour['price']*100; ?>",

"currency": "INR",

"name": "Tourism Management System",

"description": "Tour Booking Payment",

"handler": function (response){

window.location.href = "payment_success.php?tour_id=<?php echo $tour_id; ?>";

}

};

var rzp1 = new Razorpay(options);

document.getElementById('pay-btn').onclick = function(e){

rzp1.open();

e.preventDefault();

}

</script>

</body>

</html>