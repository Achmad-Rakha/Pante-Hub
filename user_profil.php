<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <div class="card" style="text-align:center;">
        <div style="width:80px; height:80px; background:#2196F3; border-radius:50%; margin:auto;"></div>
        <h3><?php echo $_SESSION['nama'] ?? 'User'; ?></h3>
        <p>Kontak: <?php echo $_SESSION['user_id'] ?? '-'; ?></p>
    </div>
    <div class="card">
        <h4>Riwayat Pemesanan</h4>
        <p style="color:#666;">Gazebo Pantai Indah - Lunas</p>
    </div>
</div>