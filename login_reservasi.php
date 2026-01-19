<?php
session_start();
include 'koneksi.php';


if (isset($_SESSION['admin_logged_in'])) {
    header("Location: tampil_reservasi.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = trim($_POST['password']);

    
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        
       
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        
        header("Location: tampil_reservasi.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Nail Art</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Admin Login</h2>
    
    <?php if(isset($error)) : ?>
        <p style="color: #dc2626; background: #fee2e2; padding: 10px; border-radius: 8px; text-align: center; font-size: 14px; border: 1px solid #fecdd3;">
            <?= $error; ?>
        </p>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Username</label>
        <input type="text" name="username" required autocomplete="off" placeholder="Masukkan username">
        
        <label>Password</label>
        <input type="password" name="password" required placeholder="Masukkan password">
        
        <button type="submit" name="login">Masuk ke Sistem</button>
    </form>
</div>
</body>
</html>