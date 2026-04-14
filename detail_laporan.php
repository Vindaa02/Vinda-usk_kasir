<?php
session_start();
require 'koneksi.php';
require 'header.php';

if (!isset($_GET['id'])) {
    header("Location: laporan.php");
    exit;
}

$id_penjualan = $_GET['id'];

// Get Penjualan Header
$stmt = $koneksi->prepare("SELECT p.*, pel.nama_pelanggan, pel.alamat, pel.nomor_telepon FROM penjualan p JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan WHERE p.id_penjualan = ?");
$stmt->bind_param("i", $id_penjualan);
$stmt->execute();
$header = $stmt->get_result()->fetch_assoc();

if (!$header) {
    echo "<div class='page-header'><h2>Transaksi tidak ditemukan</h2></div>";
    require 'footer.php';
    exit;
}

// Get Detail items
$stmt_detail = $koneksi->prepare("SELECT d.*, pr.nama_produk, pr.harga FROM detail_penjualan d JOIN produk pr ON d.id_produk = pr.id_produk WHERE d.id_penjualan = ?");
$stmt_detail->bind_param("i", $id_penjualan);
$stmt_detail->execute();
$details = $stmt_detail->get_result();

?>

<div class="page-header">
    <div style="display:flex; align-items:center; gap:20px;">
        <a href="laporan.php" class="btn" style="width:auto; padding:8px 16px; background:var(--bg-panel); border:1px solid var(--border-color); color:var(--text-primary); text-decoration:none;">&larr; Kembali</a>
        <h2>Detail Transaksi #<?= str_pad($id_penjualan, 5, "0", STR_PAD_LEFT) ?></h2>
    </div>
</div>

<div class="glass-panel" style="padding: 32px; max-width: 800px; margin: 0 auto; background:rgba(30, 41, 59, 0.9);">
    
    <!-- Invoice Header -->
    <div style="display:flex; justify-content:space-between; margin-bottom:40px; border-bottom:1px solid var(--border-color); padding-bottom:24px;">
        <div>
            <h3 style="color:var(--accent-blue); margin-bottom:8px; font-size:24px;">INVOICE</h3>
            <p style="color:var(--text-secondary);">Tanggal: <?= $header['tanggal_penjualan'] ?></p>
        </div>
        <div style="text-align:right;">
            <p style="font-weight:bold; color:var(--text-primary);"><?= htmlspecialchars($header['nama_pelanggan']) ?></p>
            <p style="color:var(--text-secondary);"><?= htmlspecialchars($header['alamat']) ?></p>
            <p style="color:var(--text-secondary);">Telp: <?= htmlspecialchars($header['nomor_telepon']) ?></p>
        </div>
    </div>

    <!-- Rincian Produk -->
    <table style="width:100%; border-collapse:collapse; margin-bottom:30px;">
        <thead>
            <tr style="border-bottom:2px solid var(--border-color);">
                <th style="padding:12px 0; text-align:left; color:var(--text-secondary);">Produk</th>
                <th style="padding:12px 0; text-align:center; color:var(--text-secondary);">Harga Satuan</th>
                <th style="padding:12px 0; text-align:center; color:var(--text-secondary);">Qty</th>
                <th style="padding:12px 0; text-align:right; color:var(--text-secondary);">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($d = $details->fetch_assoc()): ?>
            <tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
                <td style="padding:16px 0;"><?= htmlspecialchars($d['nama_produk']) ?></td>
                <td style="padding:16px 0; text-align:center;">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                <td style="padding:16px 0; text-align:center;"><?= $d['jumlah_produk'] ?></td>
                <td style="padding:16px 0; text-align:right; font-weight:500;">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="display:flex; justify-content:flex-end;">
        <div style="width:300px;">
            <div style="display:flex; justify-content:space-between; font-size:24px; font-weight:bold;">
                <span>Total Bayar:</span>
                <span style="color:var(--accent-green);">Rp <?= number_format($header['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</div>

<div style="text-align:center; margin-top:30px;">
    <button class="btn" style="width:200px;" onclick="window.print()">Cetak Struk</button>
</div>

<!-- Print Styles -->
<style>
@media print {
    body { background: white !important; color: black !important; }
    .sidebar, .btn, .page-header a, .page-header { display: none !important; }
    .glass-panel { 
        background: white !important; 
        box-shadow: none !important; 
        border: none !important; 
        backdrop-filter: none !important; 
        color: black !important;
    }
    .main-content { padding: 0 !important; }
    * { color: black !important; }
}
</style>

<?php require 'footer.php'; ?>
