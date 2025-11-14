<?php
// deleteProgja.php - Menghapus Program Kerja dan detail panitianya
session_start();

// 1. Cek Otorisasi: Harus login
if (!isset($_SESSION['loggedin'])) {
    // PERBAIKAN PATH: Redirect ke halaman login di folder pages/
    header("Location: ../pages/login.php");
    exit;
}

// Sertakan koneksi database (Naik dua level dari actions/ ke includes/)
require_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    // PERBAIKAN PATH: Redirect ke halaman kelola di folder admin/ jika koneksi gagal
    header("Location: ../admin/kelolaProgja.php?error=db_koneksi_gagal");
    exit;
}

// Ambil ID Progja dari URL
$id_progja = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Pastikan ID valid
if ($id_progja <= 0) {
    // PERBAIKAN PATH: Redirect ke halaman kelola di folder admin/ jika ID invalid
    header("Location: ../admin/kelolaProgja.php?error=invalid_id");
    exit;
}

// --- 2. Mulai Transaksi Database ---
mysqli_begin_transaction($mysqli);
$all_success = true;

try {
    
    // 2a. Hapus data dari tabel panitia_detail (Child table)
    $query_delete_panitia = "DELETE FROM panitia_detail WHERE id_progja = ?";
    $stmt_panitia = mysqli_prepare($mysqli, $query_delete_panitia);
    
    if (!$stmt_panitia) {
        throw new Exception("Error prepare statement panitia: " . mysqli_error($mysqli));
    }
    
    mysqli_stmt_bind_param($stmt_panitia, "i", $id_progja);
    
    if (!mysqli_stmt_execute($stmt_panitia)) {
        throw new Exception("Gagal menghapus detail panitia.");
    }
    
    mysqli_stmt_close($stmt_panitia);


    // 2b. Hapus data dari tabel program_kerja (Parent table)
    $query_delete_progja = "DELETE FROM program_kerja WHERE id_progja = ?";
    $stmt_progja = mysqli_prepare($mysqli, $query_delete_progja);
    
    if (!$stmt_progja) {
        throw new Exception("Error prepare statement progja: " . mysqli_error($mysqli));
    }
    
    mysqli_stmt_bind_param($stmt_progja, "i", $id_progja);
    
    if (!mysqli_stmt_execute($stmt_progja)) {
        throw new Exception("Gagal menghapus Program Kerja utama.");
    }

    // Jika sampai sini tidak ada error, Commit transaksi
    mysqli_commit($mysqli);

    // 3. Redirect dengan pesan sukses
    // PERBAIKAN PATH: Redirect ke halaman kelola di folder admin/
    header("Location: ../admin/kelolaProgja.php?status=dihapus");
    exit;

} catch (Exception $e) {
    // Jika terjadi error, Rollback transaksi
    mysqli_rollback($mysqli);
    
    // 4. Redirect dengan pesan error
    // PERBAIKAN PATH: Redirect ke halaman kelola di folder admin/
    header("Location: ../admin/kelolaProgja.php?error=gagal_hapus");
    exit;
    
} finally {
    // Tutup koneksi
    if (isset($stmt_progja)) mysqli_stmt_close($stmt_progja);
    mysqli_close($mysqli);
}
?>