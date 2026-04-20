<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <div class="card">
        <h3>Grafik Pendapatan</h3>
        <div style="display:flex; align-items:flex-end; height:150px; gap:15px; border-bottom:2px solid #ccc; padding-bottom:5px;">
            <div style="height:30%; width:30px; background:#2196F3;"></div>
            <div style="height:60%; width:30px; background:#4CAF50;"></div>
            <div style="height:90%; width:30px; background:#FF9800;"></div>
            <div style="height:50%; width:30px; background:#2196F3;"></div>
        </div>
        <p align="center">Update Transaksi Terakhir</p>
        <button onclick="window.print()" class="btn-p">Ekspor Laporan</button>
    </div>
</div>