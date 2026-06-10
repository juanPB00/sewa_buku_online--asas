<?php
session_start();
if(!isset($_SESSION["user"])){
    header("Location: user_login.php");
    exit;
}
require '../functions.php';
$data = query("SELECT * FROM buku");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Pustaka Online 21</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="user-layout">

    <!-- Top bar -->
    <div class="user-topbar">
        <div class="user-topbar-title">
            <i class="ti ti-books" style="color:var(--accent);margin-right:6px;"></i>
            Pustaka Online 21
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <div class="search-bar">
                <i class="ti ti-search search-icon"></i>
                <input type="text" id="searchInput" placeholder="Cari buku..." oninput="filterBooks()">
            </div>
            <a href="riwayat_pinjam.php" class="btn btn-outline btn-sm">
                <i class="ti ti-history"></i> History
            </a>
            <a href="../index.php" class="btn btn-danger btn-sm">
                <i class="ti ti-logout"></i> Logout
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="user-content">
        <div style="margin-bottom:20px;">
            <p style="color:var(--text-secondary);font-size:13.5px;">
                Selamat datang, <strong style="color:var(--text-primary);"><?= htmlspecialchars($_SESSION["username"]); ?></strong>
                — Silakan pilih buku yang mau dipinjam.
            </p>
        </div>

        <div class="book-grid" id="bookGrid">
            <?php foreach($data as $row): ?>
            <div class="book-card" data-search="<?= strtolower(htmlspecialchars($row['judul_buku'].' '.$row['pengarang'])); ?>">
                <?php if($row["cover_buku"] && $row["cover_buku"] !== 'default.png'): ?>
                    <img src="../img/<?= htmlspecialchars($row["cover_buku"]); ?>" class="book-cover" alt="<?= htmlspecialchars($row["judul_buku"]); ?>">
                <?php else: ?>
                    <div style="width:100%;height:200px;background:var(--accent-light);display:flex;align-items:center;justify-content:center;font-size:40px;color:var(--accent);">
                        <i class="ti ti-book"></i>
                    </div>
                <?php endif; ?>
                <div class="book-info">
                    <div class="book-title"><?= htmlspecialchars($row["judul_buku"]); ?></div>
                    <div class="book-author"><?= htmlspecialchars($row["pengarang"]); ?></div>
                    <div class="book-year"><?= htmlspecialchars($row["tahun_terbit"]); ?></div>
                    <a href="pinjam.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-block btn-sm">
                        <i class="ti ti-book-upload"></i> Pinjam
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($data)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="ti ti-books"></i></div>
            <h3>Belum ada buku</h3>
            <p>Koleksi buku belum tersedia saat ini.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>
function filterBooks() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.book-card').forEach(card => {
        card.style.display = card.dataset.search.includes(q) ? '' : 'none';
    });
}
</script>
</body>
</html>