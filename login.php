<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username / Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Catatan Belanja</title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-left">
                <h2>WELCOME BACK!</h2>
                <p>Don't have an account? <a href="#">Sign up</a></p>
                <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
                <form method="post">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="example@gmail.com" required>
                    
                    <label>Password</label>
                    <input type="password" name="password" placeholder="********" required>

                    <div class="options">
                        <label><input type="checkbox" name="remember"> Remember me</label>
                        <a href="#" class="forgot">Forgot password?</a>
                    </div>

                    <button type="submit" name="login">Sign In</button>
                </form>
            </div>
            <div class="login-right">
                <div class="circle">
                    <img src="assets/img/belanja_animasi.jpg" alt="Panda">
                </div>
            </div>
        </div>
    </div>
</body>
</html>