<?php
session_start();
require 'koneksi.php';
require 'header.php';

// Get counts
$count_produk = $koneksi->query("SELECT COUNT(*) as j FROM produk")->fetch_assoc()['j'];
$count_pelanggan = $koneksi->query("SELECT COUNT(*) as j FROM pelanggan")->fetch_assoc()['j'];
$count_transaksi = $koneksi->query("SELECT COUNT(*) as j FROM penjualan")->fetch_assoc()['j'];
$today_sales = $koneksi->query("SELECT SUM(total_harga) as j FROM penjualan WHERE DATE(tanggal_penjualan) = CURDATE()")->fetch_assoc()['j'] ?? 0;
?>

<div class="page-header">
    <h2>Dashboard</h2>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama_petugas']); ?>!</p>
</div>

<div class="stat-cards">
    <div class="glass-panel stat-card">
        <h3>Total Produk</h3>
        <p><?= $count_produk ?></p>
    </div>
    <div class="glass-panel stat-card">
        <h3>Total Pelanggan</h3>
        <p><?= $count_pelanggan ?></p>
    </div>
    <div class="glass-panel stat-card">
        <h3>Transaksi Hari Ini</h3>
        <p><?= $count_transaksi ?></p>
    </div>
    <div class="glass-panel stat-card">
        <h3>Omset Hari Ini</h3>
        <p>Rp <?= number_format($today_sales, 0, ',', '.') ?></p>
    </div>
</div>

<div class="glass-panel" style="padding: 24px;">
    <h3>Transaksi Terakhir<h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q = mysqli_query($koneksi, "
                SELECT p.*, pel.nama_pelanggan 
                FROM penjualan p 
                JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
                ORDER BY p.id_penjualan DESC LIMIT 5
            ");
            while ($row = mysqli_fetch_assoc($q)) :
            ?>
            <tr>
                <td>#<?= $row['id_penjualan'] ?></td>
                <td><?= $row['tanggal_penjualan'] ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td style="color: #6ee7b7; font-weight: bold;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($q) == 0): ?>
                <tr><td colspan="4" style="text-align:center;">Belum ada transaksi</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'footer.php';?>
