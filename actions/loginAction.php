<?php
// loginAction.php (Logika Login)
session_start();

// PERBAIKAN PATH: Sertakan koneksi database dari includes/
require '../includes/dbConnection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama = $_POST['nama'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $error_message = '';
    
    $sql = "SELECT id_pengguna, nama, password, role FROM pengguna WHERE nama = ?";
    
    $stmt = mysqli_prepare($mysqli, $sql);
    
    mysqli_stmt_bind_param($stmt, "s", $nama);
    
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi Password (Logika asli Anda dipertahankan)
        // DENGAN BARIS INI (HANYA SEMENTARA, SANGAT TIDAK AMAN!):
        if ($password_input === $user['password']) {
            
            // Login Berhasil! Set Sesi
            $_SESSION['loggedin'] = true;
            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role']; 
            
            // PERBAIKAN PATH: Arahkan pengguna ke halaman sesuai Role
            if ($user['role'] === 'admin') {
                // Redirect ke admin/dashboardAdmin.php
                header("Location: ../admin/dashboardAdmin.php");
            } else { // 'anggota'
                // Redirect ke pages/dashboardAnggota.php
                header("Location: ../pages/dashboardAnggota.php");
            }
            
            mysqli_stmt_close($stmt);
            mysqli_close($mysqli);
            exit;
            
        } else {
            $error_message = "Nama pengguna atau password salah.";
        }
    } else {
        $error_message = "Nama pengguna atau password salah.";
    }

    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
    
    mysqli_close($mysqli);

    // Jika terjadi error, simpan pesan error ke sesi dan arahkan kembali ke login.php
    $_SESSION['error'] = $error_message;
    
    // PERBAIKAN PATH: Redirect ke halaman pages/login.php
    header("Location: ../pages/login.php");
    exit;

} else {
    // Jika diakses langsung tanpa POST, arahkan ke halaman login
    header("Location: ../pages/login.php");
    exit;
}
?>