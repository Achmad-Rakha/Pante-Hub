<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pantai Paal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-pantai">
    <div class="container">
        <div class="card" style="text-align: center;">
            <h2 style="color: var(--primary); margin-bottom: 10px;">Pantai Paal</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Booking Gazebo & Tiket Online</p>
            
            <form action="proses.php" method="POST">
                <input type="text" name="kontak" placeholder="Email atau No. HP" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn-p" style="margin-top: 10px;">Masuk Sekarang</button>
            </form>
            
            <p style="font-size: 14px; margin-top: 20px;">
                Belum punya akun? <br>
                <a href="register.php" style="color: var(--primary); font-weight: bold; text-decoration: none;">Daftar Akun Baru</a>
            </p>
        </div>
    </div>
</body>
</html>