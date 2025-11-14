<?php
// logout.php - Logika untuk menghancurkan sesi dan keluar

// 1. Selalu mulai sesi di awal, agar kita bisa mengakses dan menghancurkannya
session_start();

// 2. Hapus semua variabel sesi yang disimpan dalam array $_SESSION
$_SESSION = array();

// 3. Jika menggunakan cookie sesi (default), hapus juga cookie sesi.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan sesi di sisi server
session_destroy();

// 5. Arahkan pengguna kembali ke halaman login (PERBAIKAN PATH)
// File ini ada di actions/, jadi perlu naik satu level ke folder pages/
header("Location: ../pages/login.php");
exit;
?>