<?php

$email = $_POST['email'];
$file = fopen("emails.txt", "a");
fwrite($file, $email . "\n");
fclose($file);
?>

<!DOCTYPE html>
<html>
<head>
<title>Subscription Success</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
    text-align:center;
}

.box{
    background:white;
    padding:30px;
    margin-top:100px;
    display:inline-block;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:green;
    color:white;
    text-decoration:none;
}
</style>

</head>

<body>

<div class="box">
<h2>🎉 Subscription Successful!</h2>

<p>Thank you for subscribing to <b>TechShop</b>.</p>

<p>Your Email: <b><?php echo $email; ?></b></p>

<a href="index.html">⬅ Back to Home</a>
</div>

</body>
</html>