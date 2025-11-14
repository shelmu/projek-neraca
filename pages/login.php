<?php
// login.php (UI Login)
session_start();

$error_message = '';
$success_message = '';

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']); 
}

// Menangkap pesan sukses dari registerAction.php
if (isset($_SESSION['success_register'])) {
    $success_message = $_SESSION['success_register'];
    unset($_SESSION['success_register']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Aplikasi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link CSS Kustom -->
    <link rel="stylesheet" href="../css/style.css"> 
    
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk card */
            --neraca-orange: #FF8C00; /* Oranye terang */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        .neraca-dark-body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        /* Card (Abu-abu Gelap + Teks Putih) */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
        }

        /* Card Header (Aksen Oranye) */
        .card-header {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
            border-bottom: none;
            font-weight: 700;
        }
        .card-header h2 {
            color: var(--neraca-text-dark) !important;
        }

        /* Label dan Teks Sekunder */
        .form-label, .text-secondary {
            color: #ADB5BD !important; 
        }
        .text-light-custom {
            color: var(--neraca-text-light) !important;
        }

        /* Input Form */
        .form-control {
            background-color: #2c2c2c; 
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .form-control::placeholder { 
            color: #B0B0B0 !important; 
            opacity: 1; 
        }
        .form-control:focus {
            background-color: #2c2c2c;
            color: var(--neraca-text-light);
            border-color: var(--neraca-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.4);
        }

        /* Button Primer (Solid Orange) */
        .btn-primary {
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-dark); 
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #e57f00; 
            border-color: #e57f00;
            color: var(--neraca-text-dark);
        }

        /* Button Outline Sekunder */
        .btn-outline-secondary {
            color: #ADB5BD; 
            border-color: #ADB5BD;
        }
        .btn-outline-secondary:hover {
            background-color: #495057; 
            color: var(--neraca-text-light);
            border-color: #495057;
        }

        /* Link Aksen (Daftar Sekarang) */
        .text-primary {
            color: var(--neraca-orange) !important;
        }
        .text-primary:hover {
            color: #e57f00 !important;
        }
        
        /* Garis Pemisah (HR) */
        hr {
            border-top: 1px solid #495057;
            opacity: 1;
        }
    </style>
</head>

<body class="neraca-dark-body d-flex flex-column min-vh-100 justify-content-center align-items-center"> 
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0">
                    <div class="card-header text-center p-3">
                        <h2 class="mb-0">
                            LOGIN
                        </h2>
                    </div>
                    <div class="card-body p-4">

                        <?php 
                        // Menampilkan pesan sukses dari Register
                        if ($success_message) {
                             echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($success_message) . '</div>';
                        }
                        // Menampilkan pesan error
                        if ($error_message) {
                            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_message) . '</div>';
                        }
                        ?>

                        <form method="POST" action="../actions/loginAction.php">
                            
                            <div class="mb-3">
                                <label for="username" class="form-label text-secondary">
                                    Nama Pengguna
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-lg" 
                                            id="username" name="nama" required placeholder="Masukkan Nama Pengguna">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label text-secondary">
                                    Password
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" 
                                            id="password" name="password" required placeholder="Masukkan Password">
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Masuk
                                </button>
                            </div>
                        </form>
                        
                        <hr class="mt-4">
                        
                        <!-- Tautan Daftar -->
                        <div class="text-center mt-3">
                            <p class="text-secondary mb-3">Belum punya akun? 
                                <a href="register.php" class="text-primary fw-bold text-decoration-none">Daftar Sekarang</a>
                            </p>
                            <a href="../index.php" class="btn btn-sm btn-outline-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>