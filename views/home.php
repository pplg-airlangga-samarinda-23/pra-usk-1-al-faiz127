<?php
require_once 'config/Database.php';

$database = new Database();
$db = $database->getConnection();

// Quick Stats
$stmt_prod = $db->query("SELECT COUNT(*) as total FROM produk");
$total_produk = $stmt_prod->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_sales = $db->query("SELECT SUM(total_harga) as revenue, COUNT(*) as trx FROM penjualan WHERE tanggal_penjualan = CURDATE()");
$today_sales = $stmt_sales->fetch(PDO::FETCH_ASSOC);
$revenue = $today_sales['revenue'] ? $today_sales['revenue'] : 0;
$trxCount = $today_sales['trx'] ? $today_sales['trx'] : 0;
?>

<div class="grid-cards">
    <div class="stat-card glass-panel">
        <h3>Total Produk</h3>
        <div class="value"><?= $total_produk ?></div>
    </div>
    <div class="stat-card glass-panel">
        <h3>Transaksi Hari Ini</h3>
        <div class="value"><?= $trxCount ?></div>
    </div>
    <div class="stat-card glass-panel">
        <h3>Pendapatan Hari Ini</h3>
        <div class="value">Rp <?= number_format($revenue, 0, ',', '.') ?></div>
    </div>
</div>

<div class="glass-panel" style="padding: 24px;">
    <h3>Selamat Datang di NexaPOS</h3>
    <p style="margin-top: 12px; color: var(--text-muted);">
        Anda masuk sebagai <strong><?= ucfirst($_SESSION['user_role']) ?></strong>.
        Gunakan menu di sela navigasi kiri untuk mengelola produk atau mencatat transaksi penjualan.
    </p>
</div>
