<?php include 'config.php'; $otp = $_GET['msg'] ?? '0000'; ?>
<link rel="stylesheet" href="style.css">
<div class="container" style="max-width:400px; text-align:center; margin-top:100px;">
    <div class="card">
        <h2 style="color:#2196F3">Verifikasi OTP</h2>
        <p>Kode Anda: <b style="font-size:20px;"><?php echo $otp; ?></b></p>
        <form action="proses.php" method="POST">
            <input type="text" name="otp_input" placeholder="Masukkan Kode" required>
            <button type="submit" name="cek_otp" class="btn-p">Verifikasi Akun</button>
        </form>
    </div>
</div>