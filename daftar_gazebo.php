<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">
<nav style="background:#2196F3; color:white; padding:15px;"><b>Daftar Gazebo</b></nav>
<div class="container">
    <div class="grid">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM gazebo");
        while($r = mysqli_fetch_assoc($res)): ?>
            <div class="card">
                <img src="https://via.placeholder.com/300x150?text=Gazebo" width="100%" style="border-radius:10px;">
                <h4><?php echo $r['nama_gazebo']; ?></h4>
                <p style="font-size:12px; color:#666;"><?php echo $r['nama_warung']; ?></p>
                <b style="color:#2196F3;"><?php echo rupiah($r['harga']); ?></b><br><br>
                <a href="detail_gazebo.php?id=<?php echo $r['id']; ?>" class="btn-s" style="display:block; text-align:center;">Lihat Detail</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>