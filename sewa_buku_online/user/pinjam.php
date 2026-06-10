<?php
session_start();
require '../functions.php';

if(!isset($_SESSION["user"])){
    header("Location: user_login.php");
    exit;
}

$id_buku = (int)$_GET["id"];
$buku = query("SELECT * FROM buku WHERE id = $id_buku")[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="form-container">
    <div class="form-box" style="max-width:500px;">
        <div class="form-logo"><i class="ti ti-book-upload"></i></div>
        <h1>Form Peminjaman</h1>
        <p class="subtitle">Isi data peminjaman dengan benar</p>

        <!-- Info buku -->
        <div style="background:var(--accent-light);border-radius:var(--radius-md);padding:12px 14px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
            <i class="ti ti-book" style="color:var(--accent);font-size:18px;flex-shrink:0;"></i>
            <div>
                <div style="font-weight:600;font-size:14px;"><?= htmlspecialchars($buku['judul_buku']); ?></div>
                <div style="font-size:12px;color:var(--text-secondary);"><?= htmlspecialchars($buku['pengarang']); ?></div>
            </div>
        </div>

        <form action="proses_pinjam.php" method="post">
            <input type="hidden" name="judul_buku" value="<?= htmlspecialchars($buku['judul_buku']); ?>">

            <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" placeholder="NIS" required>
            </div>
            <div class="form-group">
                <label>Nama Peminjam</label>
                <input type="text" name="nama_peminjam" placeholder="Nama lengkap" required>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: X RPL" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" required>
                </div>
            </div>
            <button type="submit" name="pinjam" class="btn btn-primary btn-block" style="margin-top:4px;">
                <i class="ti ti-book-upload"></i> Pinjam
            </button>
        </form>
        <div class="form-footer">
            <a href="user.php"><i class="ti ti-arrow-left" style="font-size:12px;"></i> Kembali</a>
        </div>
    </div>
</div>
</body>
</html>