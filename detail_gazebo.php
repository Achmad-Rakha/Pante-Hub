<?php include 'config.php'; $id=$_GET['id']; $r=mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gazebo WHERE id=$id")); ?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <div class="card">
        <img src="https://via.placeholder.com/500x300?text=Gazebo+A" width="100%" style="border-radius:10px;">
        <h2><?php echo $r['nama_gazebo']; ?></h2>
        <p><b>Fasilitas:</b> <?php echo $r['deskripsi']; ?></p>
        <p><b>Kapasitas:</b> <?php echo $r['kapasitas']; ?> Orang</p>
        <h3 style="color:#2196F3;"><?php echo rupiah($r['harga']); ?></h3>
        <a href="checkout.php?id=<?php echo $id; ?>" class="btn-p" style="display:block; text-align:center;">Pesan Sekarang</a>
    </div>
</div>