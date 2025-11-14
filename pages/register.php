<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun | Registrasi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link CSS Kustom -->
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        /* Palet Warna Kustom NERACA (Diambil dari login.php) */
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
            /* PERBAIKAN UTAMA UNTUK CENTERING VERTIKAL */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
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
            color: var(--neraca-text-dark) !important; /* Teks hitam di atas oranye */
        }

        /* Label dan Teks Sekunder */
        .form-label, .text-secondary {
            color: #ADB5BD !important; /* Abu-abu terang untuk label agar terbaca di background gelap */
        }
        
        /* Input Form */
        .form-control {
            background-color: #2c2c2c; /* Diubah: Latar belakang input sedikit lebih terang */
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        /* FIX: Menjadikan Placeholder lebih terang dan tidak transparan (sama seperti login.php) */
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

        /* Button Primer (Solid Orange - Teks Hitam) */
        .btn-primary {
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-dark); /* Teks hitam di atas oranye */
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #e57f00; /* Oranye sedikit lebih gelap saat hover */
            border-color: #e57f00;
            color: var(--neraca-text-dark);
        }

        /* Button Outline Sekunder (Kembali ke Beranda) */
        .btn-outline-secondary {
            color: #ADB5BD; 
            border-color: #ADB5BD;
        }
        .btn-outline-secondary:hover {
            background-color: #495057; 
            color: var(--neraca-text-light);
            border-color: #495057;
        }

        /* Link Aksen (Login di sini) */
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
<!-- Terapkan class centering di body -->
<body class="neraca-dark-body"> 

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-header text-center p-3">
                    <h2 class="mb-0">
                        Buat Akun Baru
                    </h2>
                </div>
                <div class="card-body p-4">
                    
                    <form action="../actions/registerAction.php" method="post" name="add">
                        
                        <div class="mb-3">
                            <label for="inputName" class="form-label">Nama Pengguna</label>
                            <div class="input-group">
                                <input type="text" class="form-control form-control-lg" id="inputName" name="name" required placeholder="Masukkan nama Anda">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="inputPassword" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" id="inputPassword" name="password" required placeholder="Kata sandi">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <input type="submit" name="submit" value="Register Akun" class="btn btn-primary btn-lg">
                        </div>
                    </form>
                    
                    <hr class="mt-4">
                        <div class="text-center mt-3">
                            <p class="text-secondary mb-3">Sudah punya akun? 
                                <a href="login.php" class="text-primary fw-bold text-decoration-none">Masuk Sekarang</a>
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