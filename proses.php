<?php
include 'config.php';

// 1. LOGIKA REGISTER
if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $otp = rand(1000, 9999);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE kontak='$kontak'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kontak sudah terdaftar!'); window.location='register.php';</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (nama, kontak, password, role, otp_code) VALUES ('$nama', '$kontak', '$pass', '$role', '$otp')");
        header("Location: otp.php?msg=$otp");
    }
    exit();
}

// 2. LOGIKA LOGIN
if (isset($_POST['login'])) {
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE kontak='$kontak' AND password='$pass'");
    if (mysqli_num_rows($res) > 0) {
        $u = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['nama'] = $u['nama'];
        $_SESSION['role'] = $u['role'];

        if ($u['role'] == 'admin') header("Location: admin_dashboard.php");
        else header("Location: user_dashboard.php");
    } else {
        echo "<script>alert('Login Gagal! Cek kembali kontak/password.'); window.location='login.php';</script>";
    }
    exit();
}

// 3. LOGIKA ADMIN UPLOAD + GAMBAR
if (isset($_POST['upload'])) {
    $id_admin = $_SESSION['user_id'];
    $warung = mysqli_real_escape_string($conn, $_POST['warung']);
    $gazebo = mysqli_real_escape_string($conn, $_POST['gazebo']);
    $harga = $_POST['harga'];
    $kapasitas = $_POST['kapasitas'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Proses File Gambar
    $filename = time() . "_" . $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    $folder = "uploads/" . $filename;

    if (move_uploaded_file($tmp_name, $folder)) {
        $query = "INSERT INTO gazebo (id_admin, nama_warung, nama_gazebo, harga, deskripsi, kapasitas, foto) 
                  VALUES ('$id_admin', '$warung', '$gazebo', '$harga', '$deskripsi', '$kapasitas', '$filename')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data Gazebo Berhasil Diupload!'); window.location='admin_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar! Pastikan ada folder bernama uploads'); window.location='admin_dashboard.php';</script>";
    }
    exit();
}

// 4. LOGIKA KONFIRMASI PEMBAYARAN -> QR
if (isset($_POST['konfirmasi_bayar'])) {
    $id_user = $_SESSION['user_id'];
    $id_gz = $_POST['id_gz'] ?? 1;
    $total = $_POST['total'] ?? 202000;
    $metode = $_POST['metode'] ?? 'Transfer';
    $tgl = date('Y-m-d');
    
    $code = "TIKET-" . date('His') . rand(10, 99);
    
    $query = "INSERT INTO transaksi (id_user, id_gazebo, tgl_kunjungan, total_bayar, metode_bayar, status, qr_code_access) 
              VALUES ('$id_user', '$id_gz', '$tgl', '$total', '$metode', 'lunas', '$code')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: qr_akses.php?code=$code");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
?>