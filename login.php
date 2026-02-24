<?php
session_start();
include "db.php";

/* Auto login using cookie */
if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $q = mysqli_query($conn, "SELECT * FROM users WHERE remember_token='$token'");
    if (mysqli_num_rows($q) == 1) {
        $_SESSION['user'] = mysqli_fetch_assoc($q);
        header("Location: dashboard.php");
    }
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie("remember_token", $token, time()+86400*7, "/");

            mysqli_query($conn,
                "UPDATE users SET remember_token='$token' WHERE id=".$user['id']
            );
        }

        header("Location: dashboard.php");
    } else {
        echo "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
<h3>Login</h3>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<label>
<input type="checkbox" name="remember"> Remember Me
</label>

<button name="login">Login</button>
</form>
</div>
</body>
</html>
