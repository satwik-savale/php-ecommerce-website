<?php 
session_start();

// Generate CAPTCHA
$captcha = rand(1000, 9999);
$_SESSION['captcha'] = $captcha;
?>
<!DOCTYPE html>
<html>
<head>

<title>Login - TechShop</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(to right, #667eea, #764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* LOGIN BOX */
.box{
    background:white;
    padding:40px;
    width:320px;
    border-radius:15px;
    box-shadow:0px 10px 30px rgba(0,0,0,0.2);
    text-align:center;
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    margin-bottom:20px;
}

/* INPUT */
input{
    padding:12px;
    margin:10px 0;
    width:100%;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#764ba2;
    box-shadow:0 0 5px rgba(118,75,162,0.3);
}

/* BUTTON */
button{
    padding:12px;
    width:100%;
    background:#764ba2;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#5a3794;
}

/* ERROR */
.error{
    color:red;
    margin-bottom:10px;
}

/* LINK */
.link{
    margin-top:15px;
    font-size:14px;
}

.link a{
    color:#764ba2;
    text-decoration:none;
    font-weight:bold;
}

.link a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="box">
<h2>Login to TechShop</h2>

<?php if(isset($_GET['error'])): ?>
    <?php if($_GET['error'] == 'captcha'): ?>
        <p class="error">Invalid CAPTCHA ❌</p>
    <?php else: ?>
        <p class="error">Invalid username or password ❌</p>
    <?php endif; ?>
<?php endif; ?>

<form action="login_process.php" method="post">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>
<p>Enter CAPTCHA: <b><?php echo $captcha; ?></b></p>

<input type="text" name="captcha" placeholder="Enter CAPTCHA" required>
<button type="submit">Login</button>

</form>

<div class="link">
    Don’t have an account? <a href="signup.php">Signup</a>
</div>

</div>

</body>
</html>