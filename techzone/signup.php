<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {

        // Ensure file exists
       if(!file_exists("users.txt")){
    $file = fopen("users.txt", "w");
    fclose($file);
}

        // Read users
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);
        $exists = false;

        foreach ($users as $user) {
          $data = explode(",", $user);

if(count($data) >= 2 && ($data[0] == $username || $data[1] == $email)) {
    $exists = true;
    break;
}
        }

        if ($exists) {
            $error = "User already exists!";
        } else {

            // Encrypt password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Save user
            $file = fopen("users.txt", "a");
            fwrite($file, $username . "," . $email . "," . $hashedPassword . "\n");
            fclose($file);

            // Redirect
          header("Location: login.php?signup=success");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Signup</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" action="signup.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Signup</button>
        <p style="text-align:center; margin-top:10px;">
    Already have an account? <a href="login.php">Login</a>
    </form>
</div>

</body>
</html>