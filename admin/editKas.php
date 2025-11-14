<?php
// editKas.php - Halaman untuk mengedit data transaksi kas

// Sertakan koneksi database (Naik satu level dari admin/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set nilai default untuk form jika gagal mengambil data
$data_kas = [
    'id_kas' => 0,
    'tanggal_transaksi' => date('Y-m-d'), // Default tanggal hari ini
    'jenis' => 'masuk',
    'nama_anggota' => '',
    'deskripsi' => '',
    'nominal' => 0,
    'divisi' => ''
];
$form_title = "Loading Data...";

// 1. Logika untuk mengambil data yang akan diedit
if (isset($_GET['id'])) {
    $id_kas = (int)$_GET['id'];
    
    // Ambil data transaksi dari database
    $query = "SELECT * FROM kas WHERE id_kas=$id_kas";
    $result = mysqli_query($mysqli, $query);

    if (mysqli_num_rows($result) > 0) {
        $data_kas = mysqli_fetch_assoc($result);
        $form_title = "Edit Transaksi Kas #" . $id_kas;
    } else {
        // Data tidak ditemukan, redirect (PATH TETAP: ke kas.php)
        header("Location: kas.php?error=datanotfound");
        exit;
    }
} else {
    // Tidak ada ID di URL, redirect (PATH TETAP: ke kas.php)
    header("Location: kas.php");
    exit;
}

// Tutup koneksi setelah selesai mengambil data
mysqli_close($mysqli); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $form_title; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/style.css"> <!-- Link CSS kustom -->
    
    <style>
        /* Palet Warna Kustom NERACA */
        :root {
            --neraca-dark: #121212; /* Hitam pekat untuk body */
            --neraca-light-dark: #212529; /* Abu-abu gelap untuk card */
            --neraca-input-bg: #2c2c2c; /* Background input sedikit lebih terang */
            --neraca-orange: #FF8C00; /* Oranye terang */
            --neraca-text-light: #F8F9FA; /* Putih terang untuk teks */
            --neraca-text-dark: #000000; /* Hitam untuk teks di atas oranye */
        }

        /* Aturan Dasar Body (Hitam + Teks Putih) */
        body {
            background-color: var(--neraca-dark) !important;
            color: var(--neraca-text-light);
        }
        
        h2 {
            color: var(--neraca-text-light) !important;
        }

        /* Card (Abu-abu Gelap + Teks Putih) */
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

        /* Label dan Teks */
        .form-label, .form-check-label {
            color: var(--neraca-text-light) !important;
        }
        
        /* Input Form */
        .form-control, .form-select, textarea {
            background-color: var(--neraca-input-bg);
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .form-control:focus, .form-select:focus, textarea:focus {
            background-color: var(--neraca-input-bg);
            color: var(--neraca-text-light);
            border-color: var(--neraca-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.4);
        }
        
        /* Placeholder Color */
        ::placeholder {
            color: #B0B0B0 !important;
            opacity: 1; 
        }

        /* Radio Button */
        .form-check-input:checked {
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
        }

        /* Button Primer (Solid Orange - Teks Hitam) */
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

        /* Button Sekunder (Kembali) */
        .btn-secondary {
            background-color: #495057;
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        /* Button Outline Danger (Hapus Transaksi) */
        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        /* Teks Danger (Bintang wajib diisi) */
        .text-danger {
            color: #dc3545 !important;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
<div class="container my-5 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- PATH TETAP: Kembali ke kas.php -->
        <a href="kas.php" class="btn btn-secondary">Kembali</a>
        <h2 class="m-0"><?php echo $form_title; ?></h2>
    </div>

    <!-- Menambahkan mx-auto dan penyesuaian lebar untuk centering -->
    <div class="card p-4 shadow-lg mx-auto" style="max-width: 800px;"> 
        <div class="card-header">
            Detail Transaksi
        </div>
        <div class="card-body">
            <!-- PERBAIKAN PATH: Action ke actions/editKasAction.php -->
            <form action="../actions/editKasAction.php" method="POST"> 
                
                <input type="hidden" name="id_kas" value="<?php echo htmlspecialchars($data_kas['id_kas']); ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Transaksi <span class="text-danger">*</span></label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kas" id="kas_masuk" value="masuk" 
                                        <?php echo ($data_kas['jenis'] == 'masuk') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="kas_masuk">Kas Masuk</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kas" id="kas_keluar" value="keluar" 
                                        <?php echo ($data_kas['jenis'] == 'keluar') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="kas_keluar">Kas Keluar</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" required 
                                    value="<?php echo htmlspecialchars($data_kas['tanggal_transaksi']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="nama_anggota" class="form-label">Nama Anggota/Sumber (Opsional)</label>
                            <input type="text" class="form-control" id="nama_anggota" name="nama_anggota" placeholder="Hanya diisi jika Kas Masuk dari Anggota/Sumber"
                                    value="<?php echo htmlspecialchars($data_kas['nama_anggota'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="nominal" name="nominal" placeholder="Contoh: 850000" required
                                    value="<?php echo htmlspecialchars($data_kas['nominal']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="divisi" class="form-label">Divisi Penanggung Jawab <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="divisi" name="divisi" placeholder="Contoh: Sekretariat" required
                                    value="<?php echo htmlspecialchars($data_kas['divisi']); ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label">Keterangan/Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required placeholder="Contoh: Pembelian ATK dan Materai..."><?php echo htmlspecialchars($data_kas['deskripsi']); ?></textarea>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary btn-lg">
                        Simpan Perubahan
                    </button>
                    <!-- PERBAIKAN PATH: Link Hapus ke actions/hapusKas.php -->
                    <a href="../actions/hapusKas.php?id=<?php echo htmlspecialchars($data_kas['id_kas']); ?>" 
                        class="btn btn-outline-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Tindakan ini tidak dapat dibatalkan.');">
                        Hapus Transaksi Ini
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>