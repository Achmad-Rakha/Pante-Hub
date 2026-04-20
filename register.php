<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">
<body style="background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh;">
    <div class="card" style="width: 380px;">
        <h2 style="color: #2196F3; text-align: center;">Registrasi</h2>
        <form action="proses.php" method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="kontak" placeholder="Email / No. HP" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="user">Daftar sebagai Pengunjung</option>
                <option value="admin">Daftar sebagai Pemilik Warung</option>
            </select>
            <button type="submit" name="register" class="btn-s" style="width:100%; margin-top:10px;">Daftar Sekarang</button>
        </form>
        <p align="center"><a href="login.php" style="text-decoration:none; color:#2196F3;">Sudah punya akun? Login</a></p>
    </div>
</body>