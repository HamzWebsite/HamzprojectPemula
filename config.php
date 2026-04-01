<?php
// config.php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'jpmgrup_db';

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
?>