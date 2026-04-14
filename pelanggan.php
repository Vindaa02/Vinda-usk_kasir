<?php
session_start();
require 'koneksi.php';

// Add Pelanggan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['nomor_telepon'];
    
    $stmt = $koneksi->prepare("INSERT INTO pelanggan (nama_pelanggan, alamat, nomor_telepon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $alamat, $no_telp);
    $stmt->execute();
    header("Location: pelanggan.php?pesan=sukses");
    exit;
}

// Delete Pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Avoid deleting the default customer (ID 1)
    if ($id != 1) {
        $koneksi->query("DELETE FROM pelanggan WHERE id_pelanggan='$id'");
    }
    header("Location: pelanggan.php?pesan=dihapus");
    exit;
}

require 'header.php';
?>

<div class="page-header">
    <h2>Manajemen Pelanggan</h2>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success">Operasi berhasil dilakukan!</div>
<?php endif; ?>

<div style="display: flex; gap: 24px;">
    <!-- Form Tambah Pelanggan -->
    <div class="glass-panel" style="padding: 24px; flex: 1; height: fit-content;">
        <h3>Tambah Pelanggan Baru</h3>
        <br>
        <form action="" method="post">
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="nomor_telepon" required>
            </div>
            <button type="submit" name="tambah" class="btn">Simpan Data</button>
        </form>
    </div>

    <!-- Tabel Daftar Pelanggan -->
    <div class="glass-panel" style="padding: 24px; flex: 2; overflow-x: auto;">
        <h3>Daftar Pelanggan</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                while ($row = mysqli_fetch_assoc($q)) :
                ?>
                <tr>
                    <td><?= $row['id_pelanggan'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['nomor_telepon']) ?></td>
                    <td>
                        <?php if($row['id_pelanggan'] != 1): ?>
                        <a href="?hapus=<?= $row['id_pelanggan'] ?>" class="btn-small btn-danger" style="text-decoration:none; color:white;" onclick="return confirm('Yakin hapus pelanggan ini?')">Hapus</a>
                        <?php else: ?>
                        <span style="color:#94a3b8;font-size:12px;">Default (Tidak bisa dihapus)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
