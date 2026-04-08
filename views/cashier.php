<?php
require_once 'config/Database.php';
require_once 'models/Product.php';
require_once 'models/Sale.php';

$database = new Database();
$db = $database->getConnection();
$productModel = new Product($db);
$saleModel = new Sale($db);

$message = '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'add_to_cart') {
        $id = $_POST['produk_id'];
        $nama = $_POST['nama_produk'];
        $harga = $_POST['harga'];
        $qty = 1;
        
        // Cek stok
        $stmt_stok = $db->prepare("SELECT stok FROM produk WHERE id = ?");
        $stmt_stok->execute([$id]);
        $stok_db = $stmt_stok->fetchColumn();

        if ($stok_db > 0) {
            if (isset($_SESSION['cart'][$id])) {
                if($_SESSION['cart'][$id]['qty'] < $stok_db) {
                    $_SESSION['cart'][$id]['qty'] += 1;
                } else {
                    $message = "<div class='alert'>Stok tidak mencukupi!</div>";
                }
            } else {
                $_SESSION['cart'][$id] = [
                    'nama' => $nama,
                    'harga' => $harga,
                    'qty' => $qty
                ];
            }
        } else {
            $message = "<div class='alert'>Stok habis!</div>";
        }
    } elseif ($_POST['action'] == 'remove') {
        $id = $_POST['produk_id'];
        unset($_SESSION['cart'][$id]);
    } elseif ($_POST['action'] == 'checkout') {
        if(count($_SESSION['cart']) > 0) {
            $total_harga = 0;
            $items = [];
            foreach($_SESSION['cart'] as $id => $item) {
                $subtotal = $item['harga'] * $item['qty'];
                $total_harga += $subtotal;
                $items[] = [
                    'produk_id' => $id,
                    'jumlah' => $item['qty'],
                    'subtotal' => $subtotal
                ];
            }

            $saleModel->user_id = $_SESSION['user_id'];
            $saleModel->total_harga = $total_harga;
            $saleModel->items = $items;

            if($saleModel->checkout()) {
                $_SESSION['cart'] = [];
                $message = "<div class='alert alert-success'>Transaksi berhasil dicatat!</div>";
            } else {
                $message = "<div class='alert'>Gagal memproses transaksi!</div>";
            }
        }
    }
}

// Get all products to display
$products = $productModel->readAll();
?>

<?= $message ?>

<div class="pos-layout">
    <!-- Area Produk -->
    <div class="products-area">
        <h3 style="margin-bottom: 24px;">Pilih Produk</h3>
        <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <?php while($row = $products->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="glass-panel" style="padding: 16px; text-align:center;">
                <h4 style="margin-bottom: 8px;"><?= htmlspecialchars($row['nama_produk']) ?></h4>
                <p style="color: var(--primary); font-weight:bold; margin-bottom: 12px;">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 16px;">
                    Stok: <?= $row['stok'] ?>
                </div>
                
                <form action="dashboard.php?page=cashier" method="POST">
                    <input type="hidden" name="action" value="add_to_cart">
                    <input type="hidden" name="produk_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="nama_produk" value="<?= htmlspecialchars($row['nama_produk']) ?>">
                    <input type="hidden" name="harga" value="<?= $row['harga'] ?>">
                    <button type="submit" class="btn" <?= $row['stok'] <= 0 ? 'disabled' : '' ?> style="<?= $row['stok'] <= 0 ? 'opacity:0.5;cursor:not-allowed;' : '' ?>">
                        Tambah
                    </button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Area Keranjang -->
    <div class="cart-panel glass-panel">
        <div style="padding: 20px; border-bottom: 1px solid var(--glass-border);">
            <h3>Keranjang</h3>
        </div>
        
        <div class="cart-items" style="padding: 20px;">
            <?php 
            $grand_total = 0;
            if(empty($_SESSION['cart'])): 
            ?>
                <p style="text-align: center; color: var(--text-muted); margin-top: 40px;">Keranjang kosong.</p>
            <?php else: ?>
                <?php foreach($_SESSION['cart'] as $id => $item): ?>
                <?php 
                    $subtotal = $item['harga'] * $item['qty']; 
                    $grand_total += $subtotal;
                ?>
                <div class="cart-item">
                    <div>
                        <strong><?= $item['nama'] ?></strong>
                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top:4px;">
                            <?= $item['qty'] ?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <strong style="display:block; margin-bottom:4px;">Rp <?= number_format($subtotal, 0, ',', '.') ?></strong>
                        <form action="dashboard.php?page=cashier" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="produk_id" value="<?= $id ?>">
                            <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size:0.8rem;">Hapus</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="cart-summary" style="padding: 20px; background: rgba(15,23,42,0.9); border-radius: 0 0 16px 16px;">
            <div class="d-flex justify-between" style="margin-bottom: 16px; font-size: 1.2rem;">
                <span>Total:</span>
                <strong>Rp <?= number_format($grand_total, 0, ',', '.') ?></strong>
            </div>
            
            <form action="dashboard.php?page=cashier" method="POST">
                <input type="hidden" name="action" value="checkout">
                <button type="submit" class="btn btn-success" <?= empty($_SESSION['cart']) ? 'disabled' : '' ?> style="<?= empty($_SESSION['cart']) ? 'opacity:0.5;cursor:not-allowed;' : '' ?>">
                    Proses Pembayaran (Checkout)
                </button>
            </form>
        </div>
    </div>
</div>
