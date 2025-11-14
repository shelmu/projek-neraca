<?php
// detailProgja.php
session_start();

// Cek Otorisasi: Harus login
if (!isset($_SESSION['loggedin'])) {
    // PERBAIKAN PATH: Redirect ke halaman login di pages/
    header("Location: ../pages/login.php");
    exit;
}

// Sertakan koneksi database (Naik satu level dari admin/ ke includes/)
require_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$proker_details = null;
$id_proker = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_proker <= 0) {
    // PATH TETAP: kelolaProgja.php ada di folder yang sama (admin/)
    header("Location: kelolaProgja.php");
    exit;
}

// --- 1. AMBIL DATA UTAMA PROGJA ---
$query_main = "SELECT * FROM program_kerja WHERE id_progja = $id_proker";
$result_main = mysqli_query($mysqli, $query_main);

if (mysqli_num_rows($result_main) > 0) {
    $proker_details = mysqli_fetch_assoc($result_main);
    $form_title = "Detail Transaksi Kas #" . $id_proker; // Judul utama
} else {
    // PATH TETAP: kelolaProgja.php ada di folder yang sama (admin/)
    header("Location: kelolaProgja.php?error=datanotfound");
    exit;
}

// --- 2. AMBIL DATA DETAIL PANITIA ---
$query_panitia = "SELECT nama, jabatan, bidang FROM panitia_detail WHERE id_progja = $id_proker ORDER BY bidang, FIELD(jabatan, 'Ketua Panitia', 'Sekretaris Panitia', 'Bendahara Panitia', 'Koordinator', 'Anggota')";
$result_panitia = mysqli_query($mysqli, $query_panitia);

// --- 3. MENGELOMPOKKAN PANITIA UNTUK TAMPILAN CARD ---
$inti_panitia = [];
$bidang_panitia = [];

// Tambahkan Ketua Panitia (diambil dari data utama)
$inti_panitia[] = ['jabatan' => 'Ketua Panitia', 'nama' => $proker_details['ketua_panitia']];


while ($anggota = mysqli_fetch_assoc($result_panitia)) {
    if ($anggota['bidang'] === 'Inti') {
        // Hanya tambahkan Inti yang BUKAN Ketua Panitia (karena Ketua sudah di atas)
        if ($anggota['jabatan'] !== 'Ketua Panitia') {
             $inti_panitia[] = $anggota;
        }
    } else {
        $bidang_panitia[$anggota['bidang']][] = $anggota;
    }
}


// Fungsi untuk format mata uang Rupiah
function formatRupiah($angka){
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk menentukan badge status
function getStatusBadge($status) {
    $class = ($status === 'Selesai') ? 'bg-success' : 'bg-danger';
    return '<span class="badge ' . $class . '">' . $status . '</span>';
}

// Tutup koneksi
mysqli_close($mysqli); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Progja | <?php echo htmlspecialchars($proker_details['nama_progja']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet"> 
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk card */
            --neraca-input-bg: #2c2c2c; /* Background list item bergantian */
            --neraca-orange: #FF8C00; /* Oranye terang */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        h2, h4, h5 {
            color: var(--neraca-text-light) !important;
        }
        
        /* Teks default */
        p, .lead, .list-group-item strong {
             color: var(--neraca-text-light) !important;
        }

        /* Card Kontainer & Header */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
        }
        .card-header {
            /* Warna Card Header diubah agar konsisten */
            background-color: var(--neraca-orange) !important; 
            color: var(--neraca-text-dark) !important;
            font-weight: 700;
        }
        .card-header.bg-secondary { /* Header card Anggaran dan Deskripsi */
            background-color: var(--neraca-light-dark) !important;
            color: var(--neraca-text-light) !important;
            border-bottom: 1px solid #343a40;
        }
        .card-header.bg-dark { /* Header BPH */
             background-color: #000 !important;
             color: var(--neraca-orange) !important;
        }
        .card-header.bg-info { /* Header Aksi Cepat */
             background-color: #495057 !important;
             color: var(--neraca-text-light) !important;
        }
        
        /* Aksen Judul Section */
        .section-title {
            color: var(--neraca-orange) !important;
            border-bottom: 2px solid var(--neraca-orange) !important;
            padding-bottom: 5px;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }

        /* List Group (Panitia) */
        .list-group-item {
            background-color: var(--neraca-light-dark) !important;
            border-color: #343a40;
            color: var(--neraca-text-light);
        }
        .list-group-item:nth-child(odd) {
             background-color: var(--neraca-input-bg) !important; /* Warna baris bergantian */
        }
        .list-group-item .badge {
             /* Pastikan badge di list group tetap terlihat */
             color: var(--neraca-text-dark) !important;
        }

        /* Badge di List Group */
        .badge.bg-primary {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
        }
        .text-success {
             color: #198754 !important; /* Biarkan hijau/merah standar untuk meaning kas */
        }
        .text-danger {
             color: #dc3545 !important;
        }
        
        /* Tombol Aksi */
        .btn-secondary {
            background-color: #495057;
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .btn-success {
            background-color: #198754;
            border-color: #198754;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: var(--neraca-text-dark);
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php include '../includes/navbarAdmin.php'; ?>

    <div class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark">Detail Program Kerja: <?php echo htmlspecialchars($proker_details['nama_progja']); ?></h2>
            <a href="kelolaProgja.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Progja
            </a>
        </div>

        <div class="row">
            <div class="col-lg-12">
                
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header">
                        Informasi Utama
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>ID Proker:</strong> #<?php echo $id_proker; ?></p>
                        <p class="mb-1"><strong>Divisi Induk:</strong> <?php echo htmlspecialchars($proker_details['divisi_induk']); ?></p>
                        <p class="mb-1"><strong>Ketua Panitia:</strong> <?php echo htmlspecialchars($proker_details['ketua_panitia']); ?></p>
                        <p class="mb-1"><strong>Status:</strong> <?php echo getStatusBadge($proker_details['status']); ?></p>
                        
                        <hr class="my-2" style="border-top: 1px solid #343a40;">
                        
                        <p class="mb-1"><strong>Realisasi Tanggal:</strong> <?php echo htmlspecialchars($proker_details['realisasi_tanggal']); ?></p>
                        <p class="mb-1"><strong>Target Selesai:</strong> <?php echo htmlspecialchars($proker_details['target_selesai']); ?></p>
                    </div>
                </div>

                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-secondary">
                        Anggaran dan Deskripsi
                    </div>
                    <div class="card-body">
                        <p class="lead"><strong>Anggaran Biaya:</strong> <span class="fw-bold text-success"><?php echo formatRupiah($proker_details['anggaran']); ?></span></p>
                        <hr style="border-top: 1px solid #343a40;">
                        <h5>Deskripsi Proyek:</h5>
                        <p><?php echo nl2br(htmlspecialchars($proker_details['deskripsi_progja'])); ?></p>
                    </div>
                </div>
                
                <div class="d-flex justify-content-start gap-3 mb-5">
                    <a href="../actions/generatePDF.php?id=<?php echo $id_proker; ?>" class="btn btn-success">
                        <i class="bi bi-file-pdf-fill"></i> Unduh Versi PDF
                    </a>
                    <a href="editProgja.php?id=<?php echo $id_proker; ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit Progja
                    </a>
                    <a href="../actions/deleteProgja.php?id=<?php echo $id_proker; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus progja ini?');">
                        <i class="bi bi-trash"></i> Hapus Progja
                    </a>
                </div>
                
                <h4 class="section-title">Susunan Panitia</h4>
                <div class="row">
                    
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm border border-dark">
                            <div class="card-header bg-dark fw-bold">
                                BADAN PENGURUS HARIAN (BPH)
                            </div>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($inti_panitia as $anggota): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary me-2"><?php echo htmlspecialchars(strtoupper($anggota['jabatan'])); ?></span>
                                        <strong><?php echo htmlspecialchars($anggota['nama']); ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <?php foreach ($bidang_panitia as $bidang => $anggota_list): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm border border-dark">
                                <div class="card-header bg-secondary">
                                    BIDANG: <?php echo htmlspecialchars(strtoupper($bidang)); ?>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($anggota_list as $anggota): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="fw-bold"><?php echo htmlspecialchars($anggota['jabatan']); ?></div>
                                            <div><?php echo htmlspecialchars($anggota['nama']); ?></div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
                </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>