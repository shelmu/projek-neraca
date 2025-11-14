<?php
// kas.php
session_start();

// Sertakan file koneksi database (Naik satu level dari admin/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    // Tampilkan pesan error jika koneksi gagal
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 1. QUERY UNTUK RINGKASAN SALDO
$result_summary = mysqli_query($mysqli, 
    "SELECT 
        SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) AS total_keluar
    FROM kas"
);
$summary_data = mysqli_fetch_assoc($result_summary);

$total_masuk = $summary_data['total_masuk'] ?? 0;
$total_keluar = $summary_data['total_keluar'] ?? 0;
$saldo_akhir = $total_masuk - $total_keluar;

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 2. QUERY UNTUK DAFTAR TRANSAKSI
$query_transaksi = "SELECT * FROM kas ORDER BY tanggal_transaksi DESC, id_kas DESC";
$result_transaksi = mysqli_query($mysqli, $query_transaksi);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Kelola Kas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/style.css"> <!-- Link CSS Kustom -->
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk card/navbar/footer */
            --neraca-orange: #FF8C00; /* Oranye terang */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        .neraca-dark-body {
            background-color: var(--neraca-dark) !important; 
            color: var(--neraca-text-light) !important;
        }
        
        /* Heading dan Teks Umum */
        h2, h5, .text-dark, .text-secondary {
            color: var(--neraca-text-light) !important;
        }
        
        /* Card Background */
        .card {
            background-color: var(--neraca-light-dark) !important;
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
        }
        .card-header {
            background-color: #2c2c2c !important; /* Header card sedikit lebih terang */
            border-bottom: 1px solid #343a40;
        }

        /* Ringkasan Saldo (Card di atas) */
        .h4.text-success { color: #5cb85c !important; }
        .h4.text-danger { color: #d9534f !important; }
        .h4.text-primary { color: var(--neraca-orange) !important; }
        
        /* Text Uppercase Card Header */
        .text-uppercase.text-success { color: #5cb85c !important; }
        .text-uppercase.text-danger { color: #d9534f !important; }
        .text-uppercase.text-primary { color: var(--neraca-orange) !important; }

        /* Garis Pemisah (HR) */
        hr {
            border-top: 1px solid #495057;
            opacity: 1;
        }

        /* ---------------------------------- */
        /* Gaya Tabel Dark Mode Kustom */
        /* ---------------------------------- */

        /* Header Tabel (Aksen Oranye) */
        .table-dark th {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
            border-color: #e57f00 !important;
            font-weight: 700;
        }
        
        /* Isi Sel Tabel */
        .table tbody td {
            color: var(--neraca-text-light) !important;
        }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #1a1a1a; /* Baris ganjil lebih gelap */
        }
        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: var(--neraca-light-dark); /* Baris genap seperti card background */
        }
        .table-hover > tbody > tr:hover > * {
            background-color: #343a40; /* Hover effect */
            color: var(--neraca-text-light) !important; 
        }
        .table > :not(caption) > * > * {
            border-color: #343a40; /* Warna border antar sel */
        }
        
        /* Input dan Select Filter */
        .form-control, .form-select {
            background-color: #2c2c2c;
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .form-control:focus, .form-select:focus {
            background-color: #2c2c2c;
            color: var(--neraca-text-light);
            border-color: var(--neraca-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.4);
        }

        /* Button Aksi */
        .btn-primary {
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-dark); 
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #e57f00; 
            border-color: #e57f00;
        }

        /* Button Info, Success, Danger */
        .btn-info {
            background-color: #17A2B8; /* Info */
            border-color: #17A2B8;
            color: white;
        }
        .btn-success {
            background-color: #28A745; /* Success */
            border-color: #28A745;
            color: white;
        }
        .btn-danger {
            background-color: #DC3545; /* Danger */
            border-color: #DC3545;
            color: white;
        }

        /* Badge Masuk/Keluar */
        .badge.bg-success { background-color: #5cb85c !important; color: white !important; }
        .badge.bg-danger { background-color: #d9534f !important; color: white !important; }

        /* Alert Styling for Dark Mode */
        .alert-success { background-color: #38761D; border-color: #38761D; color: #FFFFFF; }
        .alert-info { background-color: #1D5C76; border-color: #1D5C76; color: #FFFFFF; }
        .alert-danger { background-color: #761D1D; border-color: #761D1D; color: #FFFFFF; }
        .btn-close { filter: invert(100%); }

    </style>
</head>
<body class="neraca-dark-body">

<?php 
// PERBAIKAN PATH: Sertakan navbarAdmin.php dari includes/
include_once("../includes/navbarAdmin.php"); 
?>

<div class="container-fluid mt-4">
    <h2 class="mb-4">Manajemen Data Kas</h2>

    <?php
    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        $message = "";
        $alert_class = "";
        
        switch ($status) {
            case 'sukses':
            case 'ditambahkan':
                $message = "Transaksi berhasil **ditambahkan**!";
                $alert_class = "alert-success";
                break;
            case 'diperbarui':
                $message = "Transaksi berhasil **diperbarui**!";
                $alert_class = "alert-info"; 
                break;
            case 'dihapus':
                $message = "Transaksi berhasil **dihapus**!";
                $alert_class = "alert-danger";
                break;
            default:
                break;
        }

        if (!empty($message)) {
            echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">
                    ' . $message . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
    }
    ?>
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm"> 
                <div class="card-body">
                    <div class="text-uppercase fw-bold text-success">Total Kas Masuk</div> 
                    <div class="h4 mb-0 fw-bold text-success"><?php echo formatRupiah($total_masuk); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"> 
                <div class="card-body">
                    <div class="text-uppercase fw-bold text-danger">Total Kas Keluar</div> 
                    <div class="h4 mb-0 fw-bold text-danger"><?php echo formatRupiah($total_keluar); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"> 
                <div class="card-body">
                    <div class="text-uppercase fw-bold text-primary">SALDO AKHIR</div> 
                    <div class="h4 mb-0 fw-bold text-primary"><?php echo formatRupiah($saldo_akhir); ?></div>
                </div>
            </div>
        </div>
    </div>
    <hr>

    <div class="card shadow border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0">Daftar Transaksi</h5>
            <!-- PERBAIKAN PATH: Link ke addKas.php (di folder admin/) -->
            <a href="addKas.php" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </a>
            </div>
        <div class="card-body">
            
            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="date" class="form-control" placeholder="Dari Tanggal">
                </div>
                <div class="col-md-3">
                    <input type="date" class="form-control" placeholder="Sampai Tanggal">
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option selected>Semua Jenis</option>
                        <option value="masuk">Kas Masuk</option>
                        <option value="keluar">Kas Keluar</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-info">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <button class="btn btn-success">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </button> 
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered mb-0"> 
                    <thead class="table-dark">
                        <tr>
                            <th>No</th> 
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Nama Anggota</th> 
                            <th>Deskripsi</th>
                            <th>Nominal</th>
                            <th>Divisi</th> 
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        // LOOPING DATA DARI DATABASE
                        while($data = mysqli_fetch_array($result_transaksi)) {
                            // Menggunakan badge standar
                            $badge_class = ($data['jenis'] == 'masuk') ? 'bg-success' : 'bg-danger';
                            $jenis_text = ($data['jenis'] == 'masuk') ? 'Masuk' : 'Keluar';
                            $nama_anggota = !empty($data['nama_anggota']) ? htmlspecialchars($data['nama_anggota']) : 'N/A';
                            $nominal_color = ($data['jenis'] == 'masuk') ? 'text-success' : 'text-danger';
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['tanggal_transaksi']); ?></td>
                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $jenis_text; ?></span></td>
                            <td><?php echo $nama_anggota; ?></td>
                            <td><?php echo htmlspecialchars($data['deskripsi']); ?></td> 
                            <td class="<?php echo $nominal_color; ?> fw-bold"><?php echo formatRupiah($data['nominal']); ?></td>
                            <td><?php echo htmlspecialchars($data['divisi']); ?></td> 
                            <td>
                                <!-- PERBAIKAN PATH: Edit dan Hapus -->
                                <a href="editKas.php?id=<?php echo $data['id_kas']; ?>" class="btn btn-sm btn-warning me-2"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="../actions/deleteKas.php?id=<?php echo $data['id_kas']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');"><i class="bi bi-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php } // AKHIR LOOPING ?>

                        <?php if (mysqli_num_rows($result_transaksi) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center p-3" style="color: #ADB5BD !important;">Belum ada data transaksi kas yang tercatat.</td>
                        </tr>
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
<?php 
// Tutup koneksi database
mysqli_close($mysqli);
?>