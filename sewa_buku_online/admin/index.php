<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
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
    <title>Admin - Pustaka Online 21</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">Koleksi Buku</div>
            <div class="top-bar-right">
                <a href="tambah.php" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah Buku
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="table-wrapper">
                <div class="table-toolbar">
                    <span class="table-title">Daftar Buku</span>
                    <div class="search-bar">
                        <i class="ti ti-search search-icon"></i>
                        <input type="text" id="searchInput" placeholder="Cari judul atau pengarang..." oninput="filterTable()">
                    </div>
                </div>

                <table id="bukuTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Cover</th>
                            <th>Tahun Terbit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($data as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row["no_buku"]); ?></td>
                            <td style="font-weight:500"><?= htmlspecialchars($row["judul_buku"]); ?></td>
                            <td><?= htmlspecialchars($row["pengarang"]); ?></td>
                            <td>
                                <img src="../img/<?= htmlspecialchars($row["cover_buku"]); ?>"
                                     alt="Cover"
                                     style="width:48px;height:66px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                            </td>
                            <td><?= htmlspecialchars($row["tahun_terbit"]); ?></td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="edit.php?id=<?= $row["id"]; ?>" class="btn btn-secondary btn-sm">
                                        <i class="ti ti-pencil"></i> Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $row["id"]; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        <i class="ti ti-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if(empty($data)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="ti ti-books"></i></div>
                    <h3>Belum ada buku</h3>
                    <p>Mulai tambahkan koleksi buku perpustakaan kamu.</p>
                    <a href="tambah.php" class="btn btn-primary"><i class="ti ti-plus"></i> Tambah Buku</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#bukuTable tbody tr').forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
}
</script>
</body>
</html>