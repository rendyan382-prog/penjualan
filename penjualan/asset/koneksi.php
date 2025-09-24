<?php
// Koneksi ke database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "penjualan_db";

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke utf8mb4
$conn->set_charset("utf8mb4");
?>
