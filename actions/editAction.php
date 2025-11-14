<?php
// editAction.php (Memproses update Nama, Password, dan Role)
session_start();
// Otorisasi: HANYA ADMIN yang boleh memproses ini
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once("../includes/dbConnection.php");

if (isset($_POST['update'])) {
    
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $password_input = $_POST['password'] ?? ''; 
    $role = $_POST['role'] ?? ''; // Menerima role baru dari form
    
    // Validasi dasar
    if (empty($name) || empty($role)) {
        $_SESSION['error'] = "Nama dan Role tidak boleh kosong.";
        header("Location: edit.php?id=$id");
        exit;
    }
    
    // --- P R O S E S   U P D A T E ---
    
    if (!empty($password_input)) {
        // Kasus 1: Password diisi, lakukan Hashing dan update NAMA, PASSWORD, & ROLE
        $password_hashed = password_hash($password_input, PASSWORD_DEFAULT);
        
        $sql = "UPDATE pengguna SET `nama` = ?, `password` = ?, `role` = ? WHERE `id_pengguna` = ?";
        $stmt = mysqli_prepare($mysqli, $sql);
        // Tipe data: string, string, string, integer
        mysqli_stmt_bind_param($stmt, "sssi", $name, $password_hashed, $role, $id); 
    } else {
        // Kasus 2: Password kosong, update hanya NAMA dan ROLE
        $sql = "UPDATE pengguna SET `nama` = ?, `role` = ? WHERE `id_pengguna` = ?";
        $stmt = mysqli_prepare($mysqli, $sql);
        // Tipe data: string, string, integer
        mysqli_stmt_bind_param($stmt, "ssi", $name, $role, $id); 
    }

    // Eksekusi Statement
    if (mysqli_stmt_execute($stmt)) {
        // Sukses: Arahkan kembali ke dashboard Admin dengan pesan sukses
        header("Location: ../admin/dashboardAdmin.php?status=update_success");
        exit;
    } else {
        // Gagal: Simpan pesan error di sesi dan arahkan kembali
        $_SESSION['error'] = "Gagal mengupdate data: " . mysqli_error($mysqli);
        header("Location: edit.php?id=$id");
        exit;
    }

    mysqli_stmt_close($stmt);
    // Koneksi mysqli_close() bisa ditangani di footer.php atau biarkan terbuka jika diperlukan.
} else {
    // Jika diakses tanpa POST update, arahkan ke dashboard
    header("Location: dashboardAdmin.php");
    exit;
}
?>