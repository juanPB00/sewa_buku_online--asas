<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <i class="ti ti-books"></i>
            </div>
            <div>
                <div class="sidebar-logo-name">Perpustakaan</div>
                <div class="sidebar-logo-sub">Pustaka Online 21</div>
            </div>
        </div>
    </div>

    <div class="sidebar-section">Menu</div>
    <ul class="sidebar-nav">
        <li>
            <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="ti ti-layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="tambah.php" class="<?= basename($_SERVER['PHP_SELF']) == 'tambah.php' ? 'active' : '' ?>">
                <i class="ti ti-book-plus"></i>
                <span>+ Tambah Buku</span>
            </a>
        </li>
        <li>
            <a href="admin_konfirmasi.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_konfirmasi.php' ? 'active' : '' ?>">
                <i class="ti ti-clipboard-check"></i>
                <span>Konfirmasi</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)) ?>
            </div>
            <div>
                <div class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></div>
                <div class="user-role">Admin</div>
            </div>
            <a href="../logout.php" class="sidebar-logout" title="Logout">
                <i class="ti ti-logout"></i>
            </a>
        </div>
    </div>
</div>