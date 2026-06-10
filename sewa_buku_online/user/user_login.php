<?php
session_start();
require '../functions.php';
global $conn;

if(isset($_POST["login"])){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row["password"])){
            $_SESSION["user"] = true;
            $_SESSION["username"] = $row["username"];
            header("Location: user.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="form-container">
    <div class="form-box">
        <div class="form-logo"><i class="ti ti-books"></i></div>
        <h1>Selamat Datang</h1>
        <p class="subtitle">Login untuk mengakses perpustakaan</p>

        <?php if(isset($error)): ?>
        <div class="alert alert-error"><i class="ti ti-alert-circle"></i> Username atau password salah.</div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block" style="margin-top:4px;">
                <i class="ti ti-login"></i> Masuk
            </button>
        </form>
        <div class="form-footer">
            Belum punya akun? <a href="user_register.php">Daftar sekarang</a>
        </div>
    </div>
</div>
</body>
</html>