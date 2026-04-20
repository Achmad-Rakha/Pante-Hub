<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">
<nav style="background:#2196F3; color:white; padding:15px;"><b>Pesan Tiket Pantai</b></nav>
<div class="container">
    <div class="card">
        <form action="checkout.php" method="POST">
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tgl" required>
            <label>Jumlah Pengunjung</label>
            <input type="number" name="jml" value="1" required>
            <button type="submit" name="pesan_tiket" class="btn-p" style="width:100%">Lanjut Bayar</button>
        </form>
    </div>
</div>