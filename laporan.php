<?php
session_start();
require 'koneksi.php';
require 'header.php';

// Prepare query
$filter_tgl = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$where = "";
if (!empty($filter_tgl)) {
    $where = "WHERE p.tanggal_penjualan = '" . mysqli_real_escape_string($koneksi, $filter_tgl) . "'";
}

$query = "
    SELECT p.*, pel.nama_pelanggan 
    FROM penjualan p 
    JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
    $where
    ORDER BY p.id_penjualan DESC
";
$result = mysqli_query($koneksi, $query);

?>

<div class="page-header">
    <h2>Laporan & Riwayat Penjualan</h2>
</div>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
    <div class="alert alert-success">Transaksi Berhasil Disimpan!</div>
<?php endif; ?>

<div class="glass-panel" style="padding: 24px;">
    
    <!-- Filter form -->
    <form method="get" action="" style="display:flex; gap:16px; margin-bottom:24px; align-items:flex-end;">
        <div class="form-group" style="margin-bottom:0;">
            <label>Filter Tanggal</label>
            <input type="date" name="tanggal" value="<?= $filter_tgl ?>">
        </div>
        <button type="submit" class="btn" style="width:auto; padding: 12px 24px;">Cari</button>
        <?php if (!empty($filter_tgl)): ?>
            <a href="laporan.php" class="btn" style="width:auto; background:var(--bg-panel); border:1px solid var(--border-color); color:var(--text-primary); text-decoration:none;">Reset</a>
        <?php endif; ?>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total Nominal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>#<?= str_pad($row['id_penjualan'], 5, "0", STR_PAD_LEFT) ?></td>
                <td><?= $row['tanggal_penjualan'] ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td style="color:var(--accent-green); font-weight:bold;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="detail_laporan.php?id=<?= $row['id_penjualan'] ?>" class="btn-small" style="background:var(--accent-blue); text-decoration:none; color:white;">Lihat Detail</a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="5" style="text-align:center;">Tidak ada data transaksi.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'footer.php'; ?>
