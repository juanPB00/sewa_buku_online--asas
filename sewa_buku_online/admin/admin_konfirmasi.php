<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}
require '../functions.php';
global $conn;

if(isset($_GET["konfirmasi"])){
    $id = (int)$_GET["konfirmasi"];
    mysqli_query($conn, "UPDATE peminjaman SET status = 'dipinjam' WHERE id = $id");
    echo "<script>alert('Peminjaman dikonfirmasi!'); window.location.href='admin_konfirmasi.php';</script>";
}

if(isset($_GET["kembalikan"])){
    $id = (int)$_GET["kembalikan"];
    $pinjam = query("SELECT * FROM peminjaman WHERE id = $id")[0];
    $tanggal_harus_kembali = $pinjam["tanggal_kembali"];
    $tanggal_sekarang = date("Y-m-d");
    $denda = 0;
    if($tanggal_sekarang > $tanggal_harus_kembali){
        $selisih = (strtotime($tanggal_sekarang) - strtotime($tanggal_harus_kembali)) / 86400;
        $denda = $selisih * 2000;
    }
    mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan', tanggal_real_kembali='$tanggal_sekarang', denda=$denda WHERE id=$id");
    echo "<script>alert('Buku dikembalikan! Denda: Rp " . number_format($denda) . "'); window.location.href='admin_konfirmasi.php';</script>";
}

$peminjaman = query("SELECT * FROM peminjaman ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">Konfirmasi Peminjaman</div>
        </div>

        <div class="page-content">
            <div class="table-wrapper">
                <div class="table-toolbar">
                    <span class="table-title">Daftar Peminjaman</span>
                    <div class="search-bar">
                        <i class="ti ti-search search-icon"></i>
                        <input type="text" id="searchInput" placeholder="Cari nama atau buku..." oninput="filterTable()">
                    </div>
                </div>

                <table id="pinjamTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Peminjam</th>
                            <th>Kelas</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($peminjaman as $p): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($p["nis"]); ?></td>
                            <td style="font-weight:500"><?= htmlspecialchars($p["nama_peminjam"]); ?></td>
                            <td><?= htmlspecialchars($p["kelas"]); ?></td>
                            <td><?= htmlspecialchars($p["judul_buku"]); ?></td>
                            <td><?= htmlspecialchars($p["tanggal_pinjam"]); ?></td>
                            <td><?= htmlspecialchars($p["tanggal_kembali"]); ?></td>
                            <td>
                                <?php
                                $s = $p["status"];
                                $cls = ['menunggu'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan','terlambat'=>'badge-terlambat'];
                                $label = ['menunggu'=>'Menunggu','dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','terlambat'=>'Terlambat'];
                                echo "<span class='badge " . ($cls[$s] ?? '') . "'>" . ($label[$s] ?? $s) . "</span>";
                                ?>
                            </td>
                            <td>
                                <?php if($p["status"] == "menunggu"): ?>
                                    <a href="?konfirmasi=<?= $p["id"]; ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Konfirmasi peminjaman ini?')">
                                        <i class="ti ti-check"></i> Konfirmasi
                                    </a>
                                <?php elseif($p["status"] == "dipinjam"): ?>
                                    <a href="?kembalikan=<?= $p["id"]; ?>"
                                       class="btn btn-warning btn-sm"
                                       onclick="return confirm('Tandai sebagai dikembalikan?')">
                                        <i class="ti ti-arrow-back-up"></i> Dikembalikan
                                    </a>
                                <?php else: ?>
                                    <span style="font-size:12px;color:var(--text-hint);">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if(empty($peminjaman)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="ti ti-clipboard-list"></i></div>
                    <h3>Belum ada peminjaman</h3>
                    <p>Data peminjaman akan muncul di sini.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#pinjamTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
</body>
</html>