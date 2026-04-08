<?php
require_once 'config/Database.php';
require_once 'models/Product.php';

$database = new Database();
$db = $database->getConnection();
$productModel = new Product($db);
$message = '';

// Handle actions
if(isset($_POST['action'])) {
    if($_POST['action'] == 'add') {
        $productModel->nama_produk = $_POST['nama_produk'];
        $productModel->harga = $_POST['harga'];
        $productModel->stok = $_POST['stok'];
        if($productModel->create()) {
            $message = "<div class='alert alert-success'>Produk berhasil ditambahkan!</div>";
        } else {
            $message = "<div class='alert'>Gagal menambahkan produk.</div>";
        }
    } else if($_POST['action'] == 'edit') {
        $productModel->id = $_POST['id'];
        $productModel->nama_produk = $_POST['nama_produk'];
        $productModel->harga = $_POST['harga'];
        $productModel->stok = $_POST['stok'];
        if($productModel->update()) {
            $message = "<div class='alert alert-success'>Produk berhasil diupdate!</div>";
        }
    } else if($_POST['action'] == 'delete') {
        $productModel->id = $_POST['id'];
        if($productModel->delete()) {
            $message = "<div class='alert alert-success'>Produk berhasil dihapus!</div>";
        }
    }
}

// Read products
$stmt = $productModel->readAll();
?>

<?= $message ?>

<div class="d-flex justify-between align-center" style="margin-bottom: 24px;">
    <h3>Daftar Produk</h3>
    <!-- Memicu Modal di implementasi nyata, namun untuk kemudahan kita tampilkan inline/form block disini -->
</div>

<!-- Add Product Form -->
<div class="glass-panel" style="padding: 24px; margin-bottom: 32px;">
    <h4>Tambah Produk Baru</h4>
    <form action="dashboard.php?page=products" method="POST" style="display:flex; gap:16px; margin-top:16px; align-items:flex-end; flex-wrap:wrap;">
        <input type="hidden" name="action" value="add">
        
        <div class="form-group" style="margin:0; flex:2;">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
        </div>
        <div class="form-group" style="margin:0; flex:1;">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" required min="0">
        </div>
        <div class="form-group" style="margin:0; flex:1;">
            <label>Stok Awal</label>
            <input type="number" name="stok" class="form-control" required min="0">
        </div>
        
        <button type="submit" class="btn btn-success" style="width: auto;">Simpan Produk</button>
    </form>
</div>

<!-- Products Table -->
<div class="table-container glass-panel">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th style="width:200px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>
                    <span style="<?= $row['stok'] < 5 ? 'color: var(--danger); font-weight:bold;' : '' ?>">
                        <?= $row['stok'] ?>
                    </span>
                </td>
                <td>
                    <form action="dashboard.php?page=products" method="POST" style="display:inline-block;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-danger" style="padding:8px 12px; width:auto;" onclick="return confirm('Hapus produk ini?');">Hapus</button>
                    </form>
                    <!-- Button Edit Update (simplified via prompts) -->
                    <button class="btn" style="padding:8px 12px; width:auto; background:var(--secondary);" onclick="editProduct(<?= $row['id'] ?>, '<?= addslashes($row['nama_produk']) ?>', <?= $row['harga'] ?>, <?= $row['stok'] ?>)">Edit</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Inline Edit script -->
<script>
function editProduct(id, name, price, stock) {
    let newName = prompt('Update Nama Produk:', name);
    if(newName === null) return;
    let newPrice = prompt('Update Harga:', price);
    if(newPrice === null) return;
    let newStock = prompt('Update Stok:', stock);
    if(newStock === null) return;
    
    // Create form and submit dynamically
    let form = document.createElement('form');
    form.method = 'POST';
    form.action = 'dashboard.php?page=products';
    
    let a = document.createElement('input'); a.type='hidden'; a.name='action'; a.value='edit'; form.appendChild(a);
    let idIn = document.createElement('input'); idIn.type='hidden'; idIn.name='id'; idIn.value=id; form.appendChild(idIn);
    let p1 = document.createElement('input'); p1.type='hidden'; p1.name='nama_produk'; p1.value=newName; form.appendChild(p1);
    let p2 = document.createElement('input'); p2.type='hidden'; p2.name='harga'; p2.value=newPrice; form.appendChild(p2);
    let p3 = document.createElement('input'); p3.type='hidden'; p3.name='stok'; p3.value=newStock; form.appendChild(p3);
    
    document.body.appendChild(form);
    form.submit();
}
</script>
