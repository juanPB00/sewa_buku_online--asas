<?php
session_start();
if(!isset($_SESSION["user"])){
    header("Location: user_login.php");
    exit;
}
require '../functions.php';

$username = $_SESSION["username"];
$user = query("SELECT nis FROM users WHERE username = '$username'");

if(empty($user)){
    echo "<script>alert('Data user tidak ditemukan!'); document.location.href='user_login.php';</script>";
    exit;
}

$nis = $user[0]["nis"];
$riwayat = query("SELECT * FROM peminjaman WHERE nis = '$nis' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body style="background:var(--bg-page);">
<div class="page-wrap">

    <div class="page-header">
        <div>
            <h1><i class="ti ti-history" style="color:var(--accent);margin-right:6px;"></i> History Peminjaman</h1>
            <p style="font-size:13px;color:var(--text-secondary);margin-top:2px;">
                Halo, <strong><?= htmlspecialchars($username); ?></strong>
            </p>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="user.php" class="btn btn-outline btn-sm">
                <i class="ti ti-arrow-left"></i> Daftar Buku
            </a>
            <a href="../logout.php" class="btn btn-danger btn-sm">
                <i class="ti ti-logout"></i> Logout
            </a>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="table-toolbar">
            <span class="table-title">Daftar Peminjaman</span>
            <span style="font-size:12px;color:var(--text-hint);"><?= count($riwayat); ?> transaksi</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($riwayat as $r): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td style="font-weight:500;"><?= htmlspecialchars($r["judul_buku"]); ?></td>
                    <td><?= htmlspecialchars($r["tanggal_pinjam"]); ?></td>
                    <td><?= htmlspecialchars($r["tanggal_kembali"]); ?></td>
                    <td>
                        <?php
                        $s = $r["status"];
                        $cls   = ['menunggu'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan','terlambat'=>'badge-terlambat'];
                        $label = ['menunggu'=>'Menunggu','dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','terlambat'=>'Terlambat'];
                        echo "<span class='badge " . ($cls[$s] ?? '') . "'>" . ($label[$s] ?? $s) . "</span>";
                        ?>
                    </td>
                    <td>
                        <?php if($r["denda"] > 0): ?>
                            <span style="color:var(--red-text);font-weight:500;">
                                Rp <?= number_format($r["denda"]); ?>
                            </span>
                        <?php else: ?>
                            <span style="color:var(--text-hint);">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if(empty($riwayat)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="ti ti-clipboard-list"></i></div>
            <h3>Belum ada history</h3>
            <p>Kamu belum pernah pinjem buku</p>
            <a href="user.php" class="btn btn-primary"><i class="ti ti-books"></i> Lihat Daftar Buku</a>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>