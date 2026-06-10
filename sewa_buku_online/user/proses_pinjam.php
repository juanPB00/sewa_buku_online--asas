<?php
session_start();
require '../functions.php';
global $conn;

if(!isset($_SESSION["user"])){
    header("Location: user_login.php");
    exit;
}

$judul_buku     = $_POST["judul_buku"];
$nis            = htmlspecialchars($_POST["nis"]);
$nama_peminjam  = htmlspecialchars($_POST["nama_peminjam"]);
$kelas          = htmlspecialchars($_POST["kelas"]);
$tanggal_pinjam = $_POST["tanggal_pinjam"];
$tanggal_kembali= $_POST["tanggal_kembali"];

$query = "INSERT INTO peminjaman (nis, nama_peminjam, kelas, judul_buku, tanggal_pinjam, tanggal_kembali, status)
          VALUES ('$nis','$nama_peminjam','$kelas','$judul_buku','$tanggal_pinjam','$tanggal_kembali','menunggu')";

mysqli_query($conn, $query);

if(mysqli_affected_rows($conn) > 0){
    echo "<script>alert('Peminjaman berhasil diajukan! Menunggu konfirmasi admin.'); document.location.href='riwayat_pinjam.php';</script>";
} else {
    echo "<script>alert('Gagal mengajukan peminjaman!'); document.location.href='user.php';</script>";
}
?>