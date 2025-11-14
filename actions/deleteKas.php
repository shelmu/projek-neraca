<?php
// deleteKas.php - Logika untuk menghapus data transaksi kas

// 1. Sertakan file koneksi database (Naik dua level dari actions/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Cek apakah ID Kas diterima melalui URL GET
if (isset($_GET['id'])) {
    
    // Ambil ID dan bersihkan/konversi menjadi integer
    $id_kas = (int)$_GET['id'];
    
    // 3. Query SQL untuk DELETE data berdasarkan ID
    $query = "DELETE FROM kas WHERE id_kas = $id_kas";

    // 4. Eksekusi query
    if (mysqli_query($mysqli, $query)) {
        // PERBAIKAN PATH: Redirect ke halaman daftar kas di folder admin/
        header("Location: ../admin/kas.php?status=dihapus");
        exit;
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: Data gagal dihapus.<br>Query: " . $query . "<br>Error: " . mysqli_error($mysqli);
    }
    
    // 5. Tutup koneksi
    mysqli_close($mysqli);
} else {
    // PERBAIKAN PATH: Jika ID tidak ada, redirect kembali ke halaman daftar kas di folder admin/
    header("Location: ../admin/kas.php?error=no_id_delete");
    exit;
}
?>