<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h3>Pilih Metode Pembayaran</h3>
        <form action="proses.php" method="POST">
            <input type="hidden" name="total" value="202000"> 
            <input type="hidden" name="id_gz" value="1"> 

            <label class="card" style="display: block; cursor: pointer; margin-bottom: 10px;">
                <input type="radio" name="metode" value="Transfer Bank" required> Transfer Bank
            </label>
            
            <label class="card" style="display: block; cursor: pointer; margin-bottom: 10px;">
                <input type="radio" name="metode" value="E-Wallet"> E-Wallet (DANA/OVO)
            </label>
            
            <label class="card" style="display: block; cursor: pointer; margin-bottom: 10px;">
                <input type="radio" name="metode" value="Kartu Kredit"> Kartu Kredit
            </label>

            <button type="submit" name="konfirmasi_bayar" class="btn-p" style="width: 100%; margin-top: 20px;">
                Bayar Sekarang
            </button>
        </form>
    </div>
</div>
</body>
</html>