<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}
require '../functions.php';

if(isset($_POST["submit"])){
    if(tambah($_POST) > 0){
        echo "<script>alert('Buku berhasil ditambahkan!'); document.location.href = 'index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">Tambah Buku</div>
            <div class="top-bar-right">
                <a href="index.php" class="btn btn-ghost btn-sm">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="page-content">
            <div style="max-width:520px;">
                <div class="card">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>No Buku</label>
                            <input type="number" name="no_buku" placeholder="Contoh: 001" required>
                        </div>
                        <div class="form-group">
                            <label>Judul Buku</label>
                            <input type="text" name="judul_buku" placeholder="Judul buku" required>
                        </div>
                        <div class="form-group">
                            <label>Pengarang</label>
                            <input type="text" name="pengarang" placeholder="Pengarang" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="date" name="tahun_terbit" required>
                        </div>
                        <div class="form-group">
                            <label>Cover Buku <span style="color:var(--text-hint);font-weight:400;">(JPG/PNG)</span></label>
                            <input type="file" name="cover_buku" accept="image/*" onchange="previewImg(this)">
                            <img id="imgPreview" class="img-preview" src="#" alt="Preview" style="display:none;">
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                            <i class="ti ti-plus"></i> Tambah Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function previewImg(input) {
    const preview = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>