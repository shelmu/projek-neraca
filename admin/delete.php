<?php
// delete.php - Logika untuk menghapus data pengguna/anggota

// Include the database connection file (Naik dua level dari actions/ ke includes/)
require_once("../includes/dbConnection.php");

// Get id parameter value from URL
$id = $_GET['id'];

// Delete row from the database table (disarankan menggunakan prepared statements untuk keamanan)
$result = mysqli_query($mysqli, "DELETE FROM pengguna WHERE id_pengguna = $id");

// Redirect to the main display page (PERBAIKAN PATH)
// Redirect ke halaman kelolaAnggota.php di folder admin/
header("Location: ../admin/kelolaAnggota.php");
exit; // Selalu gunakan exit setelah header redirect
?>