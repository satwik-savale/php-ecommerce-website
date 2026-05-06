<?php
session_start();

if(!isset($_SESSION['user'])){
    echo "Please login first";
    exit();
}
?><!DOCTYPE html>
<html>
<head>
<title>Home</title>
</head>

<body>

<h1>Welcome to TechShop</h1>

<div style="text-align:center; margin-top:20px;">
    <a href="dashboard.php">Home</a> |
    <a href="cart.php">Cart</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>