<?php
// kelolaProgja.php
session_start();

// Cek Otorisasi: HANYA ADMIN yang boleh mengakses halaman ini
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    // PERBAIKAN PATH: Redirect ke halaman login di pages/
    header("Location: ../pages/login.php");
    exit;
}

// Include koneksi database (Naik satu level dari admin/ ke includes/)
require_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 1. QUERY UNTUK RINGKASAN DATA
$summary_query = "
    SELECT 
        COUNT(id_progja) AS total,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
        SUM(CASE WHEN status = 'Belum Selesai' THEN 1 ELSE 0 END) AS belum_selesai
    FROM program_kerja
";
$result_summary = mysqli_query($mysqli, $summary_query);
$summary_data = mysqli_fetch_assoc($result_summary);

$total_progja = $summary_data['total'] ?? 0;
$progja_selesai = $summary_data['selesai'] ?? 0;
$progja_belum_selesai = $summary_data['belum_selesai'] ?? 0;

// 2. QUERY UNTUK DAFTAR TRANSAKSI (Tabel)
$query_progja = "
    SELECT id_progja, nama_progja, divisi_induk, target_selesai, realisasi_tanggal, status
    FROM program_kerja
    ORDER BY target_selesai ASC
";
$result_progja = mysqli_query($mysqli, $query_progja);

// Fungsi untuk menentukan badge status (menggunakan class Bootstrap standar)
function getStatusBadge($status) {
    if ($status === 'Selesai') {
        $class = 'bg-success';
    } else {
        $class = 'bg-danger'; // Belum Selesai
    }
    return '<span class="badge ' . $class . '">' . $status . '</span>';
}

// Tutup koneksi setelah selesai menarik data (opsional, tapi disarankan)
// mysqli_close($mysqli); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Program Kerja | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="../css/style.css"> <!-- PERBAIKAN PATH CSS -->
    
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; 
            --neraca-light-dark: #212529; 
            --neraca-input-bg: #2c2c2c; 
            --neraca-orange: #FF8C00; 
            --neraca-text-light: #F8F9FA; 
            --neraca-text-dark: #000000; 
        }

        /* Aturan Dasar Body */
        body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        h2, h5 {
            color: var(--neraca-text-light) !important;
        }

        /* Card Kontainer & Header */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
        }
        .card-header {
            background-color: var(--neraca-light-dark) !important; 
            color: var(--neraca-text-light) !important;
            border-bottom: 1px solid #343a40;
        }

        /* Ringkasan Data Card */
        .card.shadow-sm {
            border-top: none !important;
            border: 1px solid #343a40 !important;
        }
        .card.border-primary { border-color: var(--neraca-orange) !important; border-left: 0.25rem solid var(--neraca-orange) !important; }
        .text-primary, .border-primary { color: var(--neraca-orange) !important; }
        .text-success { color: #28a745 !important; }
        .text-danger { color: #dc3545 !important; }

        /* Tabel Styling */
        .table { color: var(--neraca-text-light); }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: var(--neraca-light-dark); color: var(--neraca-text-light); }
        .table-striped > tbody > tr:nth-of-type(even) > * { background-color: #343a40; color: var(--neraca-text-light); }
        .table-hover > tbody > tr:hover > * { background-color: #495057 !important; color: var(--neraca-text-light) !important; }
        .table thead.table-dark { background-color: var(--neraca-orange) !important; color: var(--neraca-text-dark) !important; border-bottom: 2px solid #e57f00; }
        .table thead.table-dark th { background-color: var(--neraca-orange) !important; color: var(--neraca-text-dark) !important; border-color: #e57f00; }
        
        /* Button Primer (Solid Orange) */
        .btn-primary { background-color: var(--neraca-orange); border-color: var(--neraca-orange); color: var(--neraca-text-dark); font-weight: bold; }
        .btn-primary:hover { background-color: #e57f00; border-color: #e57f00; color: var(--neraca-text-dark); }

        /* Button Detail Custom (Biru Kustom) */
        .btn-detail-custom {
            background-color: #0d6efd; 
            border-color: #0d6efd; 
            color: #ffffff;
        }
        .btn-detail-custom:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            color: #ffffff;
        }
        /* Button Warning dan Danger */
        .btn-warning { background-color: #FFC107; border-color: #FFC107; color: var(--neraca-text-dark); }
        .btn-danger { background-color: #DC3545; border-color: #DC3545; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include '../includes/navbarAdmin.php'; ?> <!-- PERBAIKAN PATH INCLUDE -->
    
    <div class="container-fluid mt-4 flex-grow-1">
        <h2 class="mb-4">Manajemen Program Kerja</h2>

        <!-- Ringkasan Proker (Data Dinamis) -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-primary h-100"> 
                    <div class="card-body">
                        <div class="text-uppercase fw-bold text-primary">Total Program Kerja</div>
                        <div class="h4 mb-0 fw-bold text-primary"><?php echo $total_progja; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-success border-start border-4 h-100"> 
                    <div class="card-body">
                        <div class="text-uppercase fw-bold text-success">Selesai</div>
                        <div class="h4 mb-0 fw-bold text-success"><?php echo $progja_selesai; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-danger border-start border-4 h-100"> 
                    <div class="card-body">
                        <div class="text-uppercase fw-bold text-danger">Belum Selesai</div>
                        <div class="h4 mb-0 fw-bold text-danger"><?php echo $progja_belum_selesai; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0">Daftar Program Kerja</h5>
                <a href="addProgja.php" class="btn btn-primary"> <!-- PATH TETAP -->
                    <i class="bi bi-plus-circle-fill"></i> Tambah Progja
                </a>
            </div>
            <div class="card-body p-0">
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0"> 
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th> 
                                <th>Nama Progja</th>
                                <th>Divisi PJ</th>
                                <th>Target Selesai</th> 
                                <th>Realisasi Tanggal</th> 
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($result_progja) > 0): ?>
                                <?php while ($progja = mysqli_fetch_assoc($result_progja)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($progja['nama_progja']); ?></td>
                                        <td><?php echo htmlspecialchars($progja['divisi_induk']); ?></td>
                                        <td><?php echo htmlspecialchars($progja['target_selesai']); ?></td>
                                        <td><?php echo htmlspecialchars($progja['realisasi_tanggal']); ?></td>
                                        <td><?php echo getStatusBadge($progja['status']); ?></td>
                                        <td>
                                            <!-- PATH TETAP: detailProgja.php ada di admin/ -->
                                            <a href="detailProgja.php?id=<?php echo $progja['id_progja']; ?>" class="btn btn-sm btn-detail-custom me-2">
                                                Detail
                                            </a>
                                            <!-- PATH TETAP: editProgja.php ada di admin/ -->
                                            <a href="editProgja.php?id=<?php echo $progja['id_progja']; ?>" class="btn btn-sm btn-warning me-2">
                                                Edit
                                            </a>
                                            <!-- PERBAIKAN PATH: deleteProgja.php ada di actions/ -->
                                            <a href="../actions/deleteProgja.php?id=<?php echo $progja['id_progja']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus Progja ini?');">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">Belum ada Program Kerja yang tercatat.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>