<?php
session_start();

// clear cart AFTER successful payment
unset($_SESSION['cart']);
?>

<h1>🎉 Payment Successful</h1>
<p>Your order has been placed.</p>

<a href="dashboard.php">Continue Shopping</a>