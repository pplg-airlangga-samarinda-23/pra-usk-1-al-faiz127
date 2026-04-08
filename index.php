<?php
session_start();
require_once 'config/Database.php';
require_once 'models/User.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$login_error = "";

if($_POST) {
    if(!empty($_POST['username']) && !empty($_POST['password'])) {
        $user->username = $_POST['username'];
        $user->password = $_POST['password'];

        if($user->login()) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_nama'] = $user->nama;
            $_SESSION['user_role'] = $user->role;
            header("Location: dashboard.php");
            exit;
        } else {
            $login_error = "Username atau password salah!";
        }
    } else {
        $login_error = "Harap isi semua kolom!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kasir P4</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card glass-panel">
            <h2>NexaPOS</h2>
            <p>Selamat datang! Masuk untuk melanjutkan.</p>
            
            <?php if(!empty($login_error)) echo "<div class='alert'>{$login_error}</div>"; ?>

            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                <button type="submit" class="btn">Masuk Sistem</button>
            </form>
        </div>
    </div>
</body>
</html>
