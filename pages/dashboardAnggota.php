<?php
// dashboardAnggota.php
session_start();
// Cek Otorisasi: Harus login dan role harus anggota
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'anggota') {
    // PERBAIKAN PATH: Redirect ke halaman login (di pages/)
    header("Location: login.php");
    exit;
}

// Sertakan koneksi database (Naik satu level dari pages/ ke includes/)
require_once("../includes/dbConnection.php");

if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$nama_anggota = htmlspecialchars($_SESSION['nama'] ?? 'Pengguna');

// --- 1. DATA ANGGOTA ---
$anggota_query = "SELECT id_pengguna, nama, role FROM pengguna ORDER BY role DESC, nama ASC";
$anggota_result = mysqli_query($mysqli, $anggota_query);


// --- 2. DATA KAS ---
$kas_query_summary = "
    SELECT 
        SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) AS total_penerimaan,
        SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) AS total_pengeluaran
    FROM kas
";
$kas_result_summary = mysqli_query($mysqli, $kas_query_summary);
$kas_summary = mysqli_fetch_assoc($kas_result_summary);

$total_penerimaan = $kas_summary['total_penerimaan'] ?? 0;
$total_pengeluaran = $kas_summary['total_pengeluaran'] ?? 0;
$arus_kas = $total_penerimaan - $total_pengeluaran;

$kas_query_riwayat = "SELECT * FROM kas ORDER BY tanggal_transaksi DESC, id_kas DESC LIMIT 5";
$kas_result_riwayat = mysqli_query($mysqli, $kas_query_riwayat);


// --- 3. DATA PROGRAM KERJA ---
$progja_query = "SELECT id_progja, nama_progja, divisi_induk, target_selesai, status FROM program_kerja ORDER BY target_selesai DESC LIMIT 5";
$progja_result = mysqli_query($mysqli, $progja_query);


// Fungsi untuk format mata uang Rupiah
function formatRupiah($angka){
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk menentukan badge status
function getStatusBadge($status) {
    // Menentukan kelas berdasarkan status
    switch ($status) {
        case 'admin':
        case 'keluar':
            $class = 'bg-danger';
            $text_class = 'text-light';
            break;
        case 'anggota':
        case 'masuk':
        case 'Selesai':
            $class = 'bg-success';
            $text_class = 'text-light';
            break;
        case 'Belum Selesai':
            // Menggunakan warna oranye untuk Belum Selesai
            $class = 'bg-warning';
            $text_class = 'text-dark'; // Teks hitam di atas oranye
            break;
        default:
            $class = 'bg-secondary';
            $text_class = 'text-light';
    }
    
    return '<span class="badge ' . $class . ' ' . $text_class . '">' . htmlspecialchars($status) . '</span>';
}

// Tutup koneksi
// mysqli_close($mysqli); 

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css"> <!-- Link CSS Kustom -->
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk card/navbar */
            --neraca-input-bg: #2c2c2c; /* Background input / list item bergantian */
            --neraca-orange: #FF8C00; /* Oranye terang (Aksen Utama) */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        h1, h3, h6, .lead, .card-title {
            color: var(--neraca-text-light) !important;
        }

        /* Card Kontainer & Header */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
            border-radius: 0.5rem;
        }
        .card-body h2, .card-body h6 {
            color: var(--neraca-text-light) !important;
        }
        
        /* Ringkasan Data Card Border (Aksen) */
        .card.border-primary { 
            border-color: var(--neraca-orange) !important;
            border-left: 0.25rem solid var(--neraca-orange) !important;
        }
        .text-primary {
            color: var(--neraca-orange) !important;
        }
        .text-secondary {
            color: #ADB5BD !important;
        }
        .text-muted {
            color: #ADB5BD !important;
        }

        /* Tabel Styling */
        .table {
            color: var(--neraca-text-light); 
        }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: var(--neraca-light-dark); 
            color: var(--neraca-text-light); 
        }
        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: var(--neraca-input-bg);
            color: var(--neraca-text-light);
        }
        .table-hover > tbody > tr:hover > * {
            --bs-table-hover-bg: #343a40; 
            background-color: #343a40 !important;
        }
        .table thead.table-dark {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
        }
        .table thead.table-dark th {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
            border-color: #e57f00; 
        }
        .table td {
             border-color: #343a40 !important;
             color: var(--neraca-text-light); 
        }
        
        /* Badge Customization */
        .badge.bg-success { background-color: #198754 !important; color: white; }
        .badge.bg-danger { background-color: #dc3545 !important; color: white; }
        .badge.bg-warning { background-color: var(--neraca-orange) !important; color: var(--neraca-text-dark); } 

        /* Button Info (Lihat Detail) */
        .btn-sm.btn-info { 
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-dark);
            font-weight: bold;
        }
        .btn-sm.btn-info:hover {
            background-color: #e57f00; 
            border-color: #e57f00;
        }
        
        /* Button Logout */
        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100"> 
    <?php include '../includes/navbarAnggota.php'; ?> <!-- PERBAIKAN PATH -->
    
    <div class="container mt-4 mb-5 flex-grow-1"> 
        <h1 class="mb-4">Dashboard Anggota</h1> 
        <p class="lead text-secondary">Selamat Datang, <span class="text-primary"><?php echo $nama_anggota; ?></span>!</p> 
        
        <!-- ============================================== -->
        <!-- 1. DATA ANGGOTA AKTIF (VIEW ONLY) -->
        <!-- ============================================== -->
        <section id="anggota" class="mb-5">
            <h3 class="mt-5 mb-3">Daftar Anggota Aktif</h3> 
            
            <div class="card shadow-lg border-0"> 
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0"> 
                            <thead class="table-dark"> 
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($anggota_result) > 0): ?>
                                    <?php while ($anggota = mysqli_fetch_assoc($anggota_result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($anggota['id_pengguna']); ?></td>
                                            <td><?php echo htmlspecialchars($anggota['nama']); ?></td>
                                            <td><?php echo getStatusBadge($anggota['role']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data pengguna ditemukan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <hr class="mt-5" style="border-top: 1px solid #343a40; opacity: 1;">
        
        <!-- ============================================== -->
        <!-- 2. KAS (RINGKASAN & RIWAYAT) -->
        <!-- ============================================== -->
        <section id="kas" class="mb-5">
            <h3 class="mt-5 mb-3">Ringkasan Arus Kas</h3> 
            
            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="card shadow-lg h-100 border-start border-4 border-success">
                        <div class="card-body">
                            <div>
                                <h6 class="card-title text-uppercase text-success mb-0">Total Penerimaan</h6> 
                                <h2 class="card-text fw-bold text-success"><?php echo formatRupiah($total_penerimaan); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg h-100 border-start border-4 border-danger">
                        <div class="card-body">
                            <div>
                                <h6 class="card-title text-uppercase text-danger mb-0">Total Pengeluaran</h6>
                                <h2 class="card-text fw-bold text-danger"><?php echo formatRupiah($total_pengeluaran); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <?php $kas_color_class = $arus_kas >= 0 ? 'text-success' : 'text-danger'; ?>
                    <div class="card shadow-lg h-100 border-start border-4 border-primary">
                        <div class="card-body">
                            <div>
                                <h6 class="card-title text-uppercase text-primary mb-0">Arus Kas Bersih</h6>
                                <h2 class="card-text fw-bold <?php echo $kas_color_class; ?>"><?php echo formatRupiah($arus_kas); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mt-5 mb-3">Riwayat Transaksi Kas Terakhir</h3> 
            
            <div class="card shadow-lg border-0"> 
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0"> 
                            <thead class="table-dark"> 
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col" class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($kas_result_riwayat) > 0): ?>
                                    <?php while ($transaksi = mysqli_fetch_assoc($kas_result_riwayat)): ?>
                                        <?php 
                                            $color_class = $transaksi['jenis'] === 'masuk' ? 'text-success' : 'text-danger'; 
                                            $nominal_text = ($transaksi['jenis'] === 'masuk' ? '+' : '-') . formatRupiah($transaksi['nominal']);
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($transaksi['tanggal_transaksi']); ?></td>
                                            <td><?php echo getStatusBadge($transaksi['jenis']); ?></td>
                                            <td><?php echo htmlspecialchars($transaksi['deskripsi']); ?></td>
                                            <td class="text-end fw-bold <?php echo $color_class; ?>"><?php echo $nominal_text; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat transaksi kas yang tercatat.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
        
        <hr class="mt-5" style="border-top: 1px solid #343a40; opacity: 1;">

        <!-- ============================================== -->
        <!-- 3. DATA PROGRAM KERJA (VIEW ONLY) -->
        <!-- ============================================== -->
        <section id="progja" class="mb-5">
            <h3 class="mt-5 mb-3">Daftar Program Kerja</h3> 
            
            <div class="card shadow-lg border-0"> 
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0"> 
                            <thead class="table-dark"> 
                                <tr>
                                    <th scope="col">Nama Progja</th>
                                    <th scope="col">Divisi</th>
                                    <th scope="col">Target Selesai</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($progja_result) > 0): ?>
                                    <?php while ($progja = mysqli_fetch_assoc($progja_result)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($progja['nama_progja']); ?></td>
                                            <td><?php echo htmlspecialchars($progja['divisi_induk']); ?></td>
                                            <td><?php echo htmlspecialchars($progja['target_selesai']); ?></td>
                                            <td><?php echo getStatusBadge($progja['status']); ?></td>
                                            <td>
                                                <!-- PATH TETAP: detailProgja-user.php ada di folder yang sama (pages/) -->
                                                <a href="detailProgja-user.php?id=<?php echo $progja['id_progja']; ?>" class="btn btn-sm btn-info">Lihat Detail</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada Program Kerja yang tercatat.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        
        <div class="text-center mt-4">
            <!-- PERBAIKAN PATH: Logout ke actions/logout.php -->
            <a href="../actions/logout.php" class="btn btn-outline-danger"> 
                Logout
            </a> 
        </div>

    </div>

    <?php include '../includes/footer.php'; ?> <!-- PERBAIKAN PATH -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>