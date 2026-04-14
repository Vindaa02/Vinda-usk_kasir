<?php
session_start();
require 'koneksi.php';

// Add Product
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_produk'];
    $harga = filter_var($_POST['harga'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $stok = filter_var($_POST['stok'], FILTER_SANITIZE_NUMBER_INT);
    
    $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->bind_param("sdi", $nama, $harga, $stok);
    $stmt->execute();
    header("Location: produk.php?pesan=sukses");
    exit;
}

// Delete Product
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Avoid deleting products already in sales, this is just simple implementation
    $koneksi->query("DELETE FROM produk WHERE id_produk='$id'");
    header("Location: produk.php?pesan=dihapus");
    exit;
}

require 'header.php';
?>

<div class="page-header">
    <h2>Manajemen Produk</h2>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success">Operasi berhasil dilakukan!</div>
<?php endif; ?>

<div style="display: flex; gap: 24px;">
    <!-- Form Tambah Produk -->
    <div class="glass-panel" style="padding: 24px; flex: 1; height: fit-content;">
        <h3>Tambah Produk Baru</h3>
        <br>
        <form action="" method="post">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" required min="0" step="100">
            </div>
            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number" name="stok" required min="0">
            </div>
            <button type="submit" name="tambah" class="btn">Simpan Produk</button>
        </form>
    </div>

    <!-- Tabel Daftar Produk -->
    <div class="glass-panel" style="padding: 24px; flex: 2; overflow-x: auto;">
        <h3>Daftar Produk</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
                while ($row = mysqli_fetch_assoc($q)) :
                ?>
                <tr>
                    <td><?= $row['id_produk'] ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_produk'] ?>" class="btn-small btn-danger" style="text-decoration:none; color:white;" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
