<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('HARGA_PATOKAN', 5000);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_batagor_cimol";

$conn = mysqli_connect($host,$user, $pass,$db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function rupiah($angka) {
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}
?>