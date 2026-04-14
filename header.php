<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir Premium</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="glass-panel sidebar" style="border-radius: 0; box-shadow: none;">
        <div class="brand">POS Kasir</div>
        <div class="nav-links">
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="produk.php" class="<?= $current_page == 'produk.php' ? 'active' : '' ?>">Produk</a>
            <a href="pelanggan.php" class="<?= $current_page == 'pelanggan.php' ? 'active' : '' ?>">Pelanggan</a>
            <a href="transaksi.php" class="<?= $current_page == 'transaksi.php' ? 'active' : '' ?>">Transaksi Baru</a>
            <a href="laporan.php" class="<?= $current_page == 'laporan.php' ? 'active' : '' ?>">Laporan</a>
            <div style="margin-top: auto;">
                <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 12px;">Logged in as: <br><strong style="color:white;"><?= htmlspecialchars($_SESSION['nama_petugas']) ?></strong></p>
                <a href="logout.php" style="color: #ef4444;">Logout</a>
            </div>
        </div>
    </div>
    <div class="main-content">
