<?php
// dashboardAdmin.php (Versi Ringkasan)
session_start();

// Cek Otorisasi:
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    // PERBAIKAN PATH: Redirect ke halaman login di folder pages/
    header("Location: ../pages/login.php");
    exit;
}

// Tidak perlu koneksi database atau fetching data di sini
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk navbar/footer/card */
            --neraca-orange: #FF8C00; /* Oranye terang */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        .neraca-dark-body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        /* Heading dan Teks Umum */
        h1, h2, h5, .lead, .text-secondary, .text-dark {
            color: var(--neraca-text-light) !important;
        }
        h2 {
            border-bottom-color: #343a40 !important; /* Border abu-abu gelap */
        }

        /* Card (Abu-abu Gelap + Efek Hover) */
        .card {
            background-color: var(--neraca-light-dark) !important;
            border: 1px solid #343a40;
            transition: all 0.3s ease;
        }
        .card:hover {
            background-color: #343a40 !important;
            border-color: var(--neraca-orange);
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.2) !important;
        }
        .card-title {
            color: var(--neraca-orange) !important; /* Judul card berwarna Oranye */
            font-weight: 700;
        }
        .card-text {
            color: #ADB5BD !important; /* Teks deskripsi card */
        }

        /* Ikon di Card */
        .fs-1 {
            color: var(--neraca-orange) !important;
        }

        /* Button di Navbar (Logout) - Style disuntikkan di navbarAdmin.php */
        
    </style>
</head>

<body class="d-flex flex-column min-vh-100 neraca-dark-body">
    
    <?php include '../includes/navbarAdmin.php'; ?> <div class="container my-5 flex-grow-1">
        <h1 class="mb-4">Dashboard Administrator</h1>
        <p class="lead">Selamat datang, Administrator <span style="color: #FF8C00;"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>!</p>
        
        <h2 class="border-bottom pb-2 mt-5 mb-4">Silahkan Kelola Data</h2>
        
        <div class="row g-4">
            
            <div class="col-md-4">
                <a href="kelolaAnggota.php" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill fs-1"></i>
                        <h5 class="card-title mt-3">Kelola Anggota</h5>
                        <p class="card-text">Lihat, tambah, ubah, dan hapus data pengguna.</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="kas.php" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cash-stack fs-1"></i>
                        <h5 class="card-title mt-3">Kelola Kas</h5>
                        <p class="card-text">Kelola semua transaksi penerimaan dan pengeluaran kas.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="kelolaProgja.php" class="card text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-card-checklist fs-1"></i>
                        <h5 class="card-title mt-3">Kelola Program Kerja</h5>
                        <p class="card-text">Atur, pantau, dan laporkan kegiatan program kerja.</p>
                    </div>
                </a>
            </div>
            
        </div>
        <div class="mb-5"></div>

    </div>

    <?php include '../includes/footer.php'; ?> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>