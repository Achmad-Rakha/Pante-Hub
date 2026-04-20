<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "pantai_booking");

if (!$conn) {
    die("Gagal konek database: " . mysqli_connect_error());
}

session_start();

function rupiah($angka){
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>