<?php
session_start();

// 🔐 Protect cart page
if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

// 🛒 Ensure cart exists
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$paymentSuccess = false;

// ✅ PRODUCT DATA
$prices = [
    "Wireless Headphones" => 1999,
    "Bluetooth Speaker" => 1499,
    "Earbuds" => 899,
    "Smart Watch" => 2999,
    "Fitness Band" => 999,
    "Advanced Smart Watch" => 3499, // ✅ FIXED
    "Phone Charger" => 499,
    "Power Bank" => 799,
    "Gaming Mouse" => 1599
];

$categories = [
    "Wireless Headphones" => "Audio",
    "Bluetooth Speaker" => "Audio",
    "Earbuds" => "Audio",
    "Smart Watch" => "Wearables",
    "Fitness Band" => "Wearables",
    "Advanced Smart Watch" => "Wearables", // ✅ FIXED
    "Phone Charger" => "Accessories",
    "Power Bank" => "Accessories",
    "Gaming Mouse" => "Accessories"
];

$categoryTotal = [];

// ✅ ➕ / ➖ CART LOGIC (VERY IMPORTANT)
if(isset($_POST['action'])){

    $product = $_POST['product'];
    $action = $_POST['action'];

    if($action == "increase"){
        $_SESSION['cart'][$product]++;
    }

    if($action == "decrease"){
        $_SESSION['cart'][$product]--;

        if($_SESSION['cart'][$product] <= 0){
            unset($_SESSION['cart'][$product]);
        }
    }
}

// 💳 Handle payment

?>
<?php
$totalAmount = 0;

foreach($_SESSION['cart'] as $product => $qty){
    if(isset($prices[$product])){
        $totalAmount += $prices[$product] * $qty;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<style>

/* Full screen overlay */
.success-box {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.success-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Big check icon */
.check {
    font-size: 60px;
    color: #28a745;
    margin-bottom: 10px;
}

/* Text */
.success-card h2 {
    color: #28a745;
    margin: 10px 0;
}

.success-card p {
    color: #555;
}

/* Button */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.btn:hover {
    background: #0056b3;
} 

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

/* Main container */
.container {
    width: 60%;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

/* Heading */
h1 {
    text-align: center;
    color: #333;
}

/* Cart items */
.cart-item {
    padding: 12px;
    margin: 10px 0;
    background: #f9f9f9;
    border-radius: 8px;
    border-left: 5px solid #4CAF50;
    font-size: 16px;
}

/* Button */
button {
    background: #28a745;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 15px;
}

button:hover {
    background: #218838;
}

/* Empty cart */
.empty {
    text-align: center;
    color: gray;
    font-size: 18px;
}

/* Back link */
a {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #007bff;
}

a:hover {
    text-decoration: underline;
}
.container{
    width:70%;
    margin:40px auto;
}

.cart-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px;
    margin-bottom:15px;
    background:white;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.cart-left h3{
    margin:0;
}

.cart-left p{
    color:gray;
}

.qty-box{
    display:flex;
    align-items:center;
    gap:10px;
    margin-top:10px;
}

.qty-box button{
    background:#ffd814;
    border:none;
    padding:6px 12px;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

.qty-box button:hover{
    background:#f7ca00;
}

.qty-box span{
    font-weight:bold;
}

.cart-right{
    font-size:20px;
    font-weight:bold;
}

.total-box{
    text-align:center;
    padding:20px;
    background:white;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.total-box button{
    background:#28a745;
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:8px;
}

.total-box button:hover{
    background:#218838;
}

</style>
</head>

<body>
<?php if($paymentSuccess): ?>
<div class="success-box">
    <div class="success-card">
        <div class="check">✔</div>
        <h2>Payment Successful!</h2>
        <p>Your order has been placed successfully.</p>

        <a href="dashboard.php" class="btn">Continue Shopping</a>
    </div>
</div>

<script>
    // ⏳ wait 3 seconds then redirect automatically
    setTimeout(function(){
        window.location.href = "dashboard.php";
    }, 3000);
</script>

<?php endif; ?>

<div class="container">

<h1>Your Cart 🛒</h1>

<p style="text-align:center;font-size:18px;">
   <?php
$totalItems = 0;
foreach($_SESSION['cart'] as $qty){
    $totalItems += $qty;
}
?>

<p style="text-align:center;font-size:18px;">
    Total Items: <?php echo $totalItems; ?>
</p>


<?php

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

   $totalAmount = 0;

foreach($_SESSION['cart'] as $product => $qty){

    if(!isset($prices[$product])) continue;

    $price = $prices[$product];
    $subtotal = $price * $qty;
    $totalAmount += $subtotal;

    echo "
    <div class='cart-row'>

        <div class='cart-left'>
            <h3>$product</h3>
            <p>Price: ₹$price</p>

            <form method='post' class='qty-box'>
                <input type='hidden' name='product' value='$product'>

                <button name='action' value='decrease'>−</button>
                <span>$qty</span>
                <button name='action' value='increase'>+</button>
            </form>
        </div>

        <div class='cart-right'>
            ₹$subtotal
        </div>

    </div>
    ";
}
echo "
<div class='total-box'>
    <h2>Total: ₹$totalAmount</h2>

    <form method='post'>
      
    </form>
</div>
";
}else{
    echo "<p class='empty'>Your cart is empty 😢</p>";
}

?>

<br>
<a href="dashboard.php">Back to Shop</a>
<div id="paypal-button-container"></div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=AdkIyvZjyx6F9vf1WFUSJLZHsKo2xxDPJhJSJEHPpvTJavftMvu-2fX3r_rL_w983OT0mfFxlb6lpgVe&currency=USD"></script>



<script>
paypal.Buttons({

    style: {
        layout: 'vertical',
        color: 'blue',
        shape: 'rect',
        label: 'paypal'
    },

    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: "<?php echo number_format((float)$totalAmount, 2, '.', ''); ?>"
                }
            }]
        });
    },

    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {

            alert("Payment Successful " + details.payer.name.given_name);

            window.location.href = "payment-success.php";

        });
    },

    onError: function(err) {
        console.log(err);
        alert("PayPal Error - check console");
    }

}).render('#paypal-button-container');
</script>
</body>
</html>