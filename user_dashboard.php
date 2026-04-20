<?php 
include 'config.php'; 
// Cek jika belum login, tendang ke halaman login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pantai Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <b>Hi, <?php echo $_SESSION['nama']; ?>!</b>
    <a href="logout.php" style="color:white; text-decoration:none; font-size: 14px;">Logout</a>
</nav>

<div class="container">
    <div class="card" style="background: linear-gradient(135deg, #2196F3, #1976D2); color: white;">
        <h2 style="margin-bottom: 5px;">Selamat Datang!</h2>
        <p style="font-size: 14px; opacity: 0.9;">Mau pesan apa hari ini di Pantai Indah?</p>
    </div>
    
    <div class="grid">
        <a href="tiket_masuk.php" class="card" style="text-decoration:none; text-align:center; display: block;">
            <div style="font-size: 40px; margin-bottom: 10px;">🎫</div>
            <b style="color: #2196F3; display: block;">Tiket Masuk</b>
            <span style="font-size: 11px; color: #999;">Beli tiket harian</span>
        </a>

        <a href="daftar_gazebo.php" class="card" style="text-decoration:none; text-align:center; display: block;">
            <div style="font-size: 40px; margin-bottom: 10px;">🏖️</div>
            <b style="color: #2196F3; display: block;">Sewa Gazebo</b>
            <span style="font-size: 11px; color: #999;">Pesan tempat istirahat</span>
        </a>

        <a href="user_profil.php" class="card" style="text-decoration:none; text-align:center; display: block;">
            <div style="font-size: 40px; margin-bottom: 10px;">📜</div>
            <b style="color: #2196F3; display: block;">Riwayat</b>
            <span style="font-size: 11px; color: #999;">Cek pesananmu</span>
        </a>

        <a href="logout.php" class="card" style="text-decoration:none; text-align:center; display: block;">
            <div style="font-size: 40px; margin-bottom: 10px;">🚪</div>
            <b style="color: #e53935; display: block;">Logout</b>
            <span style="font-size: 11px; color: #999;">Keluar aplikasi</span>
        </a>
    </div>
</div>

</body>
</html>