<?php
// File: includes/dbConnection.php
// Konfigurasi dan Koneksi ke Database MySQL

$databaseHost = 'localhost';
$databaseName = 'test';
$databaseUsername = 'root';
$databasePassword = ''; // Kosong (sesuai setup Laragon default Anda)

// Membuka koneksi baru ke server MySQL
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// Cek jika koneksi gagal
if (!$mysqli) {
    // Memberikan pesan error yang informatif di mode pengembangan (development mode)
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>