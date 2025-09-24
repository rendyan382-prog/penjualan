<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'koneksi.php';

// Cek parameter file
if (!isset($_GET['file'])) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

$file_path = $_GET['file'];

// Validasi path file untuk mencegah directory traversal
$base_dir = 'assets/uploads/products/';
$real_base_dir = realpath($base_dir);
$requested_file = realpath($base_dir . basename($file_path));

if ($requested_file === false || strpos($requested_file, $real_base_dir) !== 0) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Cek apakah file ada
if (!file_exists($requested_file)) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Ambil informasi file
$file_info = getimagesize($requested_file);
if ($file_info === false) {
    header('HTTP/1.0 403 Forbidden');
    exit;
}

// Set header
header('Content-Type: ' . $file_info['mime']);
header('Content-Length: ' . filesize($requested_file));
header('Cache-Control: public, max-age=86400'); // Cache 1 hari

// Cek apakah ini request download
if (isset($_GET['download']) && $_GET['download'] === '1') {
    header('Content-Disposition: attachment; filename="' . basename($requested_file) . '"');
}

// Output file
readfile($requested_file);
exit;
?>