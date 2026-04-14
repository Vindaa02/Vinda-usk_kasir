<?php
session_start();
require 'koneksi.php';

// Submit Transaksi
if (isset($_POST['bayar'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $cart_data = json_decode($_POST['cart_data'], true);
    $total_bayar = 0;

    if (!empty($cart_data)) {
        // Prepare to insert into penjualan
        $tanggal = date('Y-m-d');
        
        // Cek total_harga dari frontend (sebaiknya di re-calculate back-end untuk keamanan)
        foreach ($cart_data as $item) {
            $total_bayar += $item['subtotal'];
        }

        $stmt = $koneksi->prepare("INSERT INTO penjualan (tanggal_penjualan, total_harga, id_pelanggan) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $tanggal, $total_bayar, $id_pelanggan);
        
        if ($stmt->execute()) {
            $id_penjualan = $koneksi->insert_id;
            
            // Insert the details
            $stmt_detail = $koneksi->prepare("INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah_produk, subtotal) VALUES (?, ?, ?, ?)");
            $stmt_update_stok = $koneksi->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");

            foreach ($cart_data as $item) {
                $id_prod = $item['id'];
                $qty = $item['qty'];
                $subt = $item['subtotal'];

                $stmt_detail->bind_param("iiid", $id_penjualan, $id_prod, $qty, $subt);
                $stmt_detail->execute();

                $stmt_update_stok->bind_param("ii", $qty, $id_prod);
                $stmt_update_stok->execute();
            }
            header("Location: laporan.php?pesan=sukses");
            exit;
        }
    }
}

require 'header.php';

// Fetch initial data
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");

$produk_js = [];
while ($p = mysqli_fetch_assoc($produk)) {
    $produk_js[] = $p;
}
?>

<div class="page-header">
    <h2>Transaksi Baru (Point of Sale)</h2>
</div>

<div class="pos-layout">
    <!-- List of Products -->
    <div class="pos-products">
        <?php foreach ($produk_js as $p): ?>
        <div class="glass-panel product-card" onclick="addToCart(<?= $p['id_produk'] ?>, '<?= htmlspecialchars(addslashes($p['nama_produk'])) ?>', <?= $p['harga'] ?>, <?= $p['stok'] ?>)">
            <h4><?= htmlspecialchars($p['nama_produk']) ?></h4>
            <p style="font-size:12px;color:var(--text-secondary);margin-bottom:8px;">Stok: <?= $p['stok'] ?></p>
            <div class="price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Cart Sidebar -->
    <div class="glass-panel pos-cart" style="padding: 24px; display:flex; flex-direction:column; height: 100%;">
        <h3>Pesanan</h3>
        
        <form action="" method="post" id="formTransaksi" style="flex-grow:1; display:flex; flex-direction:column;">
            <div class="form-group" style="margin-top:16px;">
                <label>Pelanggan</label>
                <select name="id_pelanggan" required>
                    <?php while ($pel = mysqli_fetch_assoc($pelanggan)): ?>
                        <option value="<?= $pel['id_pelanggan'] ?>"><?= htmlspecialchars($pel['nama_pelanggan']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Cart Items Render JS -->
            <div id="cartItems" style="flex-grow:1; overflow-y:auto; margin-bottom: 20px;">
                <!-- items go here -->
                <p style="color:var(--text-secondary); font-size:14px;">Keranjang masih kosong.</p>
            </div>

            <div class="cart-total">
                <span>Total</span>
                <span id="grandTotal" style="color:var(--accent-green);">Rp 0</span>
            </div>

            <!-- Hidden Input JSON -->
            <input type="hidden" name="cart_data" id="cartData">
            
            <button type="button" class="btn" style="margin-top:20px; font-size:18px;" onclick="submitCheckout()">Proses Pembayaran</button>
            <button type="submit" name="bayar" id="btnRealSubmit" style="display:none;"></button>
        </form>
    </div>
</div>

<script>
    let cart = [];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function addToCart(id, nama, harga, stok) {
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.qty < stok) {
                existingItem.qty += 1;
                existingItem.subtotal = existingItem.qty * existingItem.harga;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            cart.push({
                id: id,
                nama: nama,
                harga: harga,
                qty: 1,
                subtotal: harga,
                maxStok: stok
            });
        }
        renderCart();
    }

    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function renderCart() {
        const cartDiv = document.getElementById('cartItems');
        const grandTotalDiv = document.getElementById('grandTotal');
        const cartInput = document.getElementById('cartData');
        
        let html = '';
        let grandTotal = 0;

        if (cart.length === 0) {
            html = '<p style="color:var(--text-secondary); font-size:14px;">Keranjang masih kosong.</p>';
        } else {
            cart.forEach(item => {
                grandTotal += item.subtotal;
                html += `
                <div class="cart-item">
                    <div style="flex-grow:1;">
                        <div style="font-weight:500;">${item.nama}</div>
                        <div style="font-size:12px; color:var(--text-secondary);">${item.qty} x ${formatRupiah(item.harga)}</div>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:flex-end;">
                        <span style="font-weight:bold;">${formatRupiah(item.subtotal)}</span>
                        <span onclick="removeItem(${item.id})" style="color:var(--accent-red); font-size:12px; cursor:pointer; margin-top:4px;">Hapus</span>
                    </div>
                </div>`;
            });
        }

        cartDiv.innerHTML = html;
        grandTotalDiv.textContent = formatRupiah(grandTotal);
        cartInput.value = JSON.stringify(cart);
    }

    function submitCheckout() {
        if (cart.length === 0) {
            alert('Tambahkan minimal 1 produk ke keranjang!');
            return;
        }
        document.getElementById('btnRealSubmit').click();
    }
</script>

<?php require 'footer.php'; ?>
