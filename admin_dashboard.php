<?php 
include 'config.php'; 
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Upload Gazebo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-pantai">
    <div class="container">
        <div class="card">
            <h3 style="text-align: center; color: var(--primary); margin-top: 0;">Upload Gazebo Baru</h3>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="warung" placeholder="Nama Warung" required>
                <input type="text" name="gazebo" placeholder="Nama Gazebo" required>
                <input type="number" name="harga" placeholder="Harga Sewa (Rp)" required>
                <input type="number" name="kapasitas" placeholder="Kapasitas Orang" required>
                <textarea name="deskripsi" placeholder="Deskripsi Fasilitas" rows="3"></textarea>
                
                <label style="font-size: 12px; color: #666;">Pilih Foto Gazebo:</label>
                <input type="file" name="foto" accept="image/*" required>
                
                <button type="submit" name="upload" class="btn-p" style="margin-top: 10px;">Upload Marketplace</button>
            </form>
            <a href="logout.php" style="display: block; text-align: center; margin-top: 15px; font-size: 13px; color: #e53935; text-decoration: none;">Keluar Panel Admin</a>
        </div>
    </div>
</body>
</html>