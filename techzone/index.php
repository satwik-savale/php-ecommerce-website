<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>

<title>TechZone | Home</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(to right, #eef2f3, #dfe9f3);
}

/* HEADER */
header{
    background: linear-gradient(90deg, #000, #434343);
    color:white;
    padding:18px;
    text-align:center;
    font-size:30px;
    font-weight:bold;
    letter-spacing:1px;
}

/* NAVBAR */
nav{
    background:#222;
    padding:12px;
    text-align:center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

nav a{
    color:white;
    margin:15px;
    text-decoration:none;
    font-size:18px;
    padding:8px 14px;
    border-radius:5px;
    transition:0.3s;
}

nav a:hover{
    background:#00c853;
    color:white;
}

/* HERO SECTION */
.hero{
    text-align:center;
    padding:100px 20px;
}

.hero h1{
    font-size:48px;
    margin-bottom:10px;
    color:#333;
}

.hero p{
    font-size:20px;
    color:#555;
}

/* BUTTON */
.btn{
    background:#00c853;
    color:white;
    padding:14px 25px;
    text-decoration:none;
    display:inline-block;
    margin-top:25px;
    border-radius:30px;
    font-size:18px;
    transition:0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn:hover{
    background:black;
    transform:scale(1.05);
}

/* CARD SECTION (NEW) */
.features{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    margin:40px;
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    width:250px;
    border-radius:12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align:center;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    margin-bottom:10px;
}

.card p{
    color:#666;
}

</style>

</head>

<body>

<header>TechZone</header>

<nav>
<a href="index.php">Home</a>

<?php if(isset($_SESSION['user'])) { ?>

    <a href="dashboard.php">Shop</a>
    <a href="cart.php">Cart</a>
    <a href="logout.php">Logout</a>

<?php } else { ?>

    <a href="login.php">Login</a>
    <a href="signup.php">Signup</a>

<?php } ?>
</nav>

<div class="hero">
    <h1>Welcome to TechZone</h1>
    <p>Your one-stop shop for amazing gadgets 🚀</p>

    <?php if(!isset($_SESSION['user'])) { ?>
        <a href="login.php" class="btn">Start Shopping</a>
    <?php } else { ?>
        <a href="dashboard.php" class="btn">Go to Shop</a>
    <?php } ?>
</div>

<!-- NEW FEATURE SECTION -->
<div class="features">
    <div class="card">
        <h3>Latest Gadgets</h3>
        <p>Explore trending tech products at best prices.</p>
    </div>

    <div class="card">
        <h3>Easy Shopping</h3>
        <p>Simple and fast shopping experience.</p>
    </div>

    <div class="card">
        <h3>Secure Checkout</h3>
        <p>Your payments are safe and secure.</p>
    </div>
</div>

</body>
</html>