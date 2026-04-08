<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$role = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaPOS Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-brand">NexaPOS</div>
            <nav>
                <a href="dashboard.php?page=home" class="nav-link <?= $page == 'home' ? 'active' : '' ?>">Dashboard</a>
                
                <?php if($role == 'admin'): ?>
                <a href="dashboard.php?page=register" class="nav-link <?= $page == 'register' ? 'active' : '' ?>">Registrasi Petugas</a>
                <?php endif; ?>
                
                <a href="dashboard.php?page=products" class="nav-link <?= $page == 'products' ? 'active' : '' ?>">Pendataan Barang</a>
                <a href="dashboard.php?page=cashier" class="nav-link <?= $page == 'cashier' ? 'active' : '' ?>">Penjualan / Kasir</a>
                <a href="logout.php" class="nav-link" style="margin-top: auto; color: var(--danger);">Keluar (Logout)</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <header style="margin-bottom: 32px; display:flex; justify-content: space-between; align-items:center;">
                <h2>
                    <?php
                        if($page == 'home') echo "Dashboard Utama";
                        else if($page == 'register') echo "Registrasi Pengguna";
                        else if($page == 'products') echo "Manajemen Produk & Stok";
                        else if($page == 'cashier') echo "Kasir Penjualan";
                    ?>
                </h2>
                <div class="user-info">
                    Login sebagai: <strong><?= htmlspecialchars($_SESSION['user_nama']) ?></strong> (<?= ucfirst($role) ?>)
                </div>
            </header>

            <!-- Dynamic Views Injection -->
            <?php
            $file = 'views/' . $page . '.php';
            if(file_exists($file)) {
                include $file;
            } else {
                echo "<div class='glass-panel' style='padding:40px; text-align:center;'><h4>Halaman tidak ditemukan.</h4></div>";
            }
            ?>
        </main>
    </div>
</body>
</html>
