<?php
require '../functions.php';
global $conn;

if(isset($_POST["register"])){
    $nis      = htmlspecialchars($_POST["nis"]);
    $nisn     = htmlspecialchars($_POST["nisn"]);
    $username = htmlspecialchars($_POST["username"]);
    $kelas    = htmlspecialchars($_POST["kelas"]);
    $email    = htmlspecialchars($_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $konfirmasi = mysqli_real_escape_string($conn, $_POST["konfirmasi"]);

    if($password !== $konfirmasi){
        $error = "Password tidak cocok!";
    } else {
        $cek = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
        if(mysqli_fetch_assoc($cek)){
            $error = "Username sudah digunakan!";
        } else {
            $password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (nis,nisn,username,kelas,email,password) VALUES ('$nis','$nisn','$username','$kelas','$email','$password')");
            echo "<script>alert('Register berhasil! Silakan login.'); document.location.href='user_login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="form-container">
    <div class="form-box">
        <div class="form-logo"><i class="ti ti-user-plus"></i></div>
        <h1>Buat Akun</h1>
        <p class="subtitle">Daftar untuk pinjam buku</p>

        <?php if(isset($error)): ?>
        <div class="alert alert-error"><i class="ti ti-alert-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="number" name="nis" placeholder="NIS" required>
                </div>
                <div class="form-group">
                    <label>NISN</label>
                    <input type="number" name="nisn" placeholder="NISN" required>
                </div>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <input type="number" name="kelas" placeholder="Kelas" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi</label>
                    <input type="password" name="konfirmasi" placeholder="Ulangi" required>
                </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary btn-block">
                <i class="ti ti-user-plus"></i> Daftar
            </button>
        </form>
        <div class="form-footer">
            Sudah punya akun? <a href="user_login.php">Login</a>
        </div>
    </div>
</div>
</body>
</html>