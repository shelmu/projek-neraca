<?php
// registerAction.php - Memproses pendaftaran pengguna baru (NON-HASHING)
session_start();

// PERBAIKAN PATH: Include koneksi database dari includes/
require_once("../includes/dbConnection.php");

if (isset($_POST['submit'])) {
    
    // 1. Ambil dan Amankan Data (tanpa hashing)
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $password_input = mysqli_real_escape_string($mysqli, $_POST['password']); 
    
    $check_name_query = "SELECT nama FROM pengguna WHERE nama = '$name'";
    $check_result = mysqli_query($mysqli, $check_name_query);
    
    $error_message = '';
    
    if (empty($name) || empty($password_input)) {
        $error_message = "Nama pengguna dan password tidak boleh kosong.";
        
    } elseif (mysqli_num_rows($check_result) > 0) {
         $error_message = "Nama pengguna tersebut sudah terdaftar. Silakan gunakan nama lain.";
        
    } else {
        
        // 2. Insert data ke database (Password dimasukkan sebagai PLAINTEXT)
        // Default role: 'anggota'
        $query = "INSERT INTO pengguna (`nama`, `password`, `role`) VALUES (?, ?, 'anggota')";
        
        $stmt = mysqli_prepare($mysqli, $query);
        // Tipe data: string, string
        mysqli_stmt_bind_param($stmt, "ss", $name, $password_input); 
        
        if (mysqli_stmt_execute($stmt)) {
            // Sukses: Set pesan sukses di SESI dan redirect ke login.php
            $_SESSION['success_register'] = "Akun Anda berhasil dibuat! Silakan masuk."; 
            mysqli_stmt_close($stmt);
            mysqli_close($mysqli);
            
            // PERBAIKAN PATH: Redirect ke pages/login.php
            header("Location: ../pages/login.php");
            exit;
            
        } else {
            $error_message = "Gagal menyimpan data ke database: " . mysqli_error($mysqli);
        }
        
        mysqli_stmt_close($stmt);
    } 

    // Redirect Error
    $_SESSION['error'] = $error_message;
    header("Location: ../pages/register.php");
    exit;
} else {
    header("Location: ../pages/register.php");
    exit;
}
?>