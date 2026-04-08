<?php
if($_SESSION['user_role'] != 'admin') {
    echo "<div class='alert'>Akses ditolak! Hanya Administrator yang dapat mengakses halaman ini.</div>";
    exit;
}

require_once 'config/Database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);
$message = '';

if($_POST) {
    if(!empty($_POST['nama']) && !empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['role'])) {
        $userModel->nama = $_POST['nama'];
        $userModel->username = $_POST['username'];
        $userModel->password = $_POST['password'];
        $userModel->role = $_POST['role'];

        if($userModel->register()) {
            $message = "<div class='alert alert-success'>Akun petugas berhasil ditambahkan!</div>";
        } else {
            $message = "<div class='alert'>Gagal menambahkan akun! Username mungkin sudah ada.</div>";
        }
    } else {
        $message = "<div class='alert'>Harap lengkapi semua isian.</div>";
    }
}
?>

<?= $message ?>

<div class="glass-panel" style="padding: 24px; max-width: 600px;">
    <h3 style="margin-bottom: 24px;">Tambah Akun Baru</h3>
    
    <form action="dashboard.php?page=register" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap Petugas" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Username untuk Login" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="form-group">
            <label>Hak Akses (Role)</label>
            <select name="role" class="form-control" required style="appearance: auto; background-color: rgba(15,23,42,0.8); color: white;">
                <option value="petugas">Petugas (Kasir)</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Pengguna</button>
    </form>
</div>
