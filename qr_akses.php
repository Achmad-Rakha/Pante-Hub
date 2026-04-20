<?php 
include 'config.php'; 
// Menangkap kode dari proses.php
$code = isset($_GET['code']) ? $_GET['code'] : 'NO-DATA'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Tiket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="text-align: center;">
<div class="container">
    <div class="card">
        <h3 style="background:#2196F3; color:white; padding:10px; border-radius:5px;">E-Tiket Pantai</h3>
        <p>Gunakan QR Code ini untuk akses masuk.</p>
        
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $code; ?>" alt="QR Code" style="margin: 20px 0;">
        
        <p>ID Pemesanan: <b style="color: #2196F3;"><?php echo $code; ?></b></p>
        <p style="color:green; font-weight: bold;">✔ Status: Valid</p>
        
        <hr>
        <a href="user_dashboard.php" class="btn-p">Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>