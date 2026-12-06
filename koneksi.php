<?php
// koneksi.php - koneksi database + helper (database tidak diubah)
if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Jakarta');

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_batagor_cimol';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
mysqli_query($conn, "SET time_zone = '+07:00'");

function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function wajib_login() {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function flash($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }