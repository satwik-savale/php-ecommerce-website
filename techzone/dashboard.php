<?php
session_start();

// 🔐 Protect page (only logged-in users)
if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

// ✅ CART LOGIC STARTS HERE
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_POST['action'])){

   $product = ucwords(strtolower($_POST['product']));
    $action = $_POST['action'];

    if($action == "increase"){

        if(isset($_SESSION['cart'][$product])){
            $_SESSION['cart'][$product]++;
        } else {
            $_SESSION['cart'][$product] = 1;
        }

    }

    if($action == "decrease"){

        if(isset($_SESSION['cart'][$product])){
            $_SESSION['cart'][$product]--;

            if($_SESSION['cart'][$product] <= 0){
                unset($_SESSION['cart'][$product]);
            }
        }

    }
}
?>



<!DOCTYPE html>
<html>
<head>
<title>TechZone Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.cart-controls{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    margin-top:10px;
    border:2px solid #fbc02d;
    border-radius:25px;
    padding:5px 10px;
    background:white;
}

.cart-controls button{
    background:none;
    color:black;
    font-size:18px;
}

.cart-controls button:hover{
    color:#0072ff;
}

.qty{
    font-weight:bold;
    font-size:18px;
    min-width:25px;
    text-align:center;
    background:#f4f4f4;
    padding:5px 10px;
    border-radius:6px;
}

.floating-cart{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#0072ff;
    color:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    text-align:center;
    z-index:1000;
    animation:fade 0.5s ease;
}

.floating-cart a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}

.floating-cart:hover{
    background:#0056cc;
}

    .success-msg{
    background:#4caf50;
    color:white;
    text-align:center;
    padding:10px;
    margin:10px auto;
    width:60%;
    border-radius:8px;
    font-weight:bold;
    animation:fade 2s ease;
}

@keyframes fade{
    0%{opacity:0; transform:translateY(-10px);}
    100%{opacity:1; transform:translateY(0);}
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
    background:linear-gradient(90deg,#111,#444);
    color:white;
}

.logo{
    font-size:24px;
    font-weight:bold;
}

.nav-links a{
    color:white;
    margin:0 10px;
    text-decoration:none;
    font-weight:500;
}

.nav-links a:hover{
    color:#00ffcc;
}    

body{
    font-family: Arial;
    background:#f4f4f4;
    margin:0;
}

header{
    background: linear-gradient(90deg, #000, #333);
    color:white;
    padding:15px;
    text-align:center;
    font-size:26px;
}

.controls{
    text-align:center;
    margin:25px;
}

.controls input,
.controls select{
    padding:10px;
    margin:5px;
    border-radius:25px;
    border:1px solid #ccc;
    outline:none;
    width:200px;
    transition:0.3s;
}

.controls input:focus,
.controls select:focus{
    border-color:#0072ff;
    box-shadow:0 0 5px rgba(0,114,255,0.3);
}

.section-title{
    margin-left:20px;
    margin-top:30px;
    font-size:22px;
    color:#333;
}

.products-row{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}

.product{
    width:240px;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    transition:0.3s ease;
    text-align:center;
    padding-bottom:15px;
}

.product:hover{
    transform:translateY(-10px);
    box-shadow:0 12px 25px rgba(0,0,0,0.25);
}

.product img{
    width:100%;
    height:160px;
    object-fit:contain;
    padding:10px;
    background:white;
}
button{
    background: linear-gradient(45deg, green, darkgreen);
    color:white;
    padding:8px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:black;
}
.hero{
    text-align:center;
    padding:40px;
    background:linear-gradient(135deg,#00c6ff,#0072ff);
    color:white;
    margin-bottom:20px;
}

.hero h1{
    margin:0;
    font-size:32px;
}

</style>

</head>

<body>

<header class="navbar">

<?php
if(isset($_SESSION['added'])){
    echo "<div class='success-msg'>✔ " . $_SESSION['added'] . " added to cart</div>";
    unset($_SESSION['added']);
}
?>

    <div class="logo">🛒 TechZone</div>

    <div class="nav-links">
        <a href="dashboard.php">Home</a>
     <?php
$count = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $qty){
        $count += $qty;
    }
}
?>

<a href="cart.php">Cart 🛍️ (<?php echo $count; ?>)</a>
        <a href="logout.php">Logout</a>
    </div>
</header>
<div class="hero">
    <h1>Welcome to TechZone ⚡</h1>
    <p>Explore the latest gadgets at best prices</p>
</div>

<div class="controls">

<input type="text" id="search" placeholder="Search gadgets..." onkeyup="updateProducts()">

<select id="categoryFilter" onchange="updateProducts()">
<option value="all">All Categories</option>
<option value="audio">Audio</option>
<option value="wearable">Wearables</option>
<option value="accessory">Accessories</option>
</select>

<select onchange="sortPrice(this.value)">
<option value="">Sort by Price</option>
<option value="low">Low to High</option>
<option value="high">High to Low</option>
</select>

</div>

<div id="products">

<h2 class="section-title">🎧 Audio Devices</h2>
<div class="products-row">

<!-- Audio products -->
<div class="product" data-category="audio" data-price="1999">
<img src="61fJZu8p1FL._AC_SL1500_.jpg" height = "200px" width="200px" ><br>
<b>Wireless Headphones</b><br>
Price: 1999<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Wireless Headphones">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Wireless Headphones";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

<div class="product" data-category="audio" data-price="1499">
<img src="bluetooth speaker.webp"><br>
<b>Bluetooth Speaker</b><br>
Price: 1499<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Bluetooth Speaker">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Bluetooth Speaker";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

<div class="product" data-category="audio" data-price="899">
<img src="earbuds.webp"><br>
<b>Earbuds</b><br>
Price: 899<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Earbuds">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Earbuds";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

</div>

<h2 class="section-title">⌚ Wearables</h2>
<div class="products-row">

<div class="product" data-category="wearable" data-price="2999">
<img src="smart watch.jpg"><br>
<b>Smart Watch</b><br>
Price: 2999<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Smart Watch">
<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Smart Watch";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>
</form>
</div>

<div class="product" data-category="wearable" data-price="999">
<img src="fitness band.webp"><br>
<b>Fitness Band</b><br>
Price: 999<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Fitness Band">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Fitness Band";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

<div class="product" data-category="wearable" data-price="3499">
<img src="advance samrt watch.webp"><br>
<b>Advance Smart Watch</b><br>
Price: 3499<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Advance Smart Watch">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Advance Smart Watch";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

</div>

<h2 class="section-title">🔌 Accessories</h2>
<div class="products-row">

<div class="product" data-category="accessory" data-price="499">
<img src="phone charger.webp"><br>
<b>Phone Charger</b><br>
Price: 499<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Phone Charger">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Phone Charger";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>

</form>
</div>

<div class="product" data-category="accessory" data-price="799">
<img src="power bank.webp"><br>
<b>Power Bank</b><br>
Price: 799<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Power Bank">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Power Bank";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>
</form>
</div>

<div class="product" data-category="accessory" data-price="1599">
<img src="gaming mouse.webp"><br>
<b>Gaming Mouse</b><br>
Price: 1599<br>
<form method="post" class="cart-controls">

<input type="hidden" name="product" value="Gaming Mouse">

<button type="submit" name="action" value="decrease">−</button>

<span class="qty">
<?php
$productName = "Gaming Mouse";
echo isset($_SESSION['cart'][$productName]) ? $_SESSION['cart'][$productName] : 0;
?>
</span>

<button type="submit" name="action" value="increase">+</button>
</form>
</div>

</div>

</div>

<h2 style="text-align:center;">Subscribe for Offers</h2>

<form action="subscribe.php" method="post" style="text-align:center;">
<input type="email" name="email" placeholder="Enter email" required>
<br><br>
<button type="submit">Subscribe</button>
</form>

<script>

function updateProducts(){

let search = document.getElementById("search").value.toLowerCase();
let category = document.getElementById("categoryFilter").value;

let products = document.getElementsByClassName("product");

for(let i=0;i<products.length;i++){

let name = products[i].innerText.toLowerCase();
let productCategory = products[i].getAttribute("data-category");

if(
    name.includes(search) &&
    (category === "all" || productCategory === category)
){
    products[i].style.display = "inline-block";
}else{
    products[i].style.display = "none";
}

}

}

function sortPrice(order){

let container = document.getElementById("products");
let items = Array.from(container.getElementsByClassName("product"));

items.sort(function(a,b){
let priceA = parseInt(a.getAttribute("data-price"));
let priceB = parseInt(b.getAttribute("data-price"));

if(order === "low"){
    return priceA - priceB;
}else{
    return priceB - priceA;
}
});

for(let i=0;i<items.length;i++){
container.appendChild(items[i]);
}

}

</script>
<?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

<div class="floating-cart">
    <b><?php echo $count; ?> items selected</b><br>
    <a href="cart.php">Go to Cart →</a>
</div>

<?php endif; ?>
</body>
</html>