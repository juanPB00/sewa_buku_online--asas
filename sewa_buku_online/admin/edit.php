<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}
require '../functions.php';

$id = (int)$_GET["id"];
$data = query("SELECT * FROM buku WHERE id = $id")[0];

if(isset($_POST["submit"])){
    if(edit($_POST) > 0){
        echo "<script>alert('Data berhasil diperbarui!'); document.location.href = 'index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">Edit Buku</div>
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
                        <input type="hidden" name="id" value="<?= $data["id"]; ?>">
                        <input type="hidden" name="cover_bukuLama" value="<?= $data["cover_buku"]; ?>">

                        <div class="form-group">
                            <label>No Buku</label>
                            <input type="number" name="no_buku" value="<?= htmlspecialchars($data["no_buku"]); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Judul Buku</label>
                            <input type="text" name="judul_buku" value="<?= htmlspecialchars($data["judul_buku"]); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Pengarang</label>
                            <input type="text" name="pengarang" value="<?= htmlspecialchars($data["pengarang"]); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="date" name="tahun_terbit" value="<?= htmlspecialchars($data["tahun_terbit"]); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Cover Saat Ini</label>
                            <img src="../img/<?= htmlspecialchars($data["cover_buku"]); ?>"
                                 id="imgPreview" class="img-preview" alt="Cover buku">
                        </div>
                        <div class="form-group">
                            <label>Ganti Cover <span style="color:var(--text-hint);font-weight:400;">(kosongkan jika ga pengen ganti)</span></label>
                            <input type="file" name="cover_buku" accept="image/*" onchange="previewImg(this)">
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                            <i class="ti ti-device-floppy"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('imgPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>