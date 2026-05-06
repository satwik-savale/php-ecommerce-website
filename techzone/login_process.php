<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];
$enteredCaptcha = $_POST['captcha'];

if($enteredCaptcha != $_SESSION['captcha']){
    header("Location: login.php?error=captcha");
    exit();
}
unset($_SESSION['captcha']);
$file = fopen("users.txt", "r");

$loginSuccess = false;

while(($line = fgets($file)) !== false){

    $data = explode(",", trim($line));

    if(count($data) < 3) continue;

    $storedUsername = $data[0];
    $storedPassword = $data[2];

    if($username == $storedUsername && password_verify($password, $storedPassword)){
        $_SESSION['user'] = $storedUsername;
        $loginSuccess = true;
        break;
    }
}

fclose($file);

if($loginSuccess){
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php?error=1");
    exit();
}
?>
