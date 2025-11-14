<?php
// editProgja.php
session_start();

// Cek Otorisasi
if (!isset($_SESSION['loggedin'])) {
    // PERBAIKAN PATH: Redirect ke halaman login di pages/
    header("Location: ../pages/login.php");
    exit;
}

// === START: KODE KONEKSI DAN PENGAMBILAN DATA ===
// Sertakan koneksi database (Naik satu level dari admin/ ke includes/)
require_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$proker_details = null;
$id_progja = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_progja <= 0) {
    // PATH TETAP: kelolaProgja.php ada di folder yang sama (admin/)
    header("Location: kelolaProgja.php");
    exit;
}

// --- 1. AMBIL DATA UTAMA PROGJA ---
// Perhatikan: Menggunakan id_progja dan nama kolom yang benar dari skema baru
$query_main = "SELECT * FROM program_kerja WHERE id_progja = $id_progja";
$result_main = mysqli_query($mysqli, $query_main);

if (mysqli_num_rows($result_main) > 0) {
    $proker_details = mysqli_fetch_assoc($result_main);
    $form_title = "Edit Program Kerja #" . $id_progja;
} else {
    // PATH TETAP: kelolaProgja.php ada di folder yang sama (admin/)
    header("Location: kelolaProgja.php?error=datanotfound");
    exit;
}

// --- 2. AMBIL DATA DETAIL PANITIA ---
$query_panitia = "SELECT nama, jabatan, bidang FROM panitia_detail WHERE id_progja = $id_progja";
$result_panitia = mysqli_query($mysqli, $query_panitia);

$list_panitia = [];
while ($anggota = mysqli_fetch_assoc($result_panitia)) {
    $list_panitia[] = $anggota;
}

// Tutup koneksi setelah selesai mengambil data
mysqli_close($mysqli); 
// === END: KODE KONEKSI DAN PENGAMBILAN DATA ===


// Data dummy untuk dropdown Divisi
$divisi_list = ['Litbang', 'Redaksi', 'Organisasi', 'Kreatif', 'Humas', 'Keuangan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $form_title; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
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
        
        h2, .form-label, .form-text {
            color: var(--neraca-text-light) !important;
        }

        /* Card Kontainer & Header */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
        }
        .card-header {
            background-color: var(--neraca-orange) !important; /* Header Card Oranye Solid */
            color: var(--neraca-text-dark) !important;
            font-weight: 700;
        }
        .card-header h5 {
            color: var(--neraca-text-dark) !important;
        }

        /* Input Form, Select, dan Textarea */
        .form-control, .form-select, textarea {
            background-color: var(--neraca-input-bg);
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        /* Memastikan opsi select di dropdown juga gelap */
        .form-select option {
            background-color: var(--neraca-light-dark);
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

        /* Teks Sekunder */
        .text-secondary, .text-muted {
            color: #ADB5BD !important;
        }

        /* Sub-judul Aksen */
        .text-primary {
            color: var(--neraca-orange) !important;
        }
        .border-bottom {
            border-bottom-color: #495057 !important; /* Border abu-abu untuk sub judul */
        }

        /* Kontainer Panitia Dinamis */
        .panitia-row.border {
            border-color: #495057 !important;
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
        
        /* Button Outline Sekunder (Tambah Panitia) */
        #add_panitia_btn {
            color: var(--neraca-orange);
            border-color: var(--neraca-orange);
        }
        #add_panitia_btn:hover {
            background-color: var(--neraca-orange);
            color: var(--neraca-text-dark);
        }

        /* Button Hapus (Danger) */
        .btn-danger {
            background-color: #DC3545;
            border-color: #DC3545;
            color: var(--neraca-text-light);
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
    
    <?php include '../includes/navbarAdmin.php'; ?> <div class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="kelolaProgja.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Progja
            </a>
            <h2><?php echo $form_title; ?></h2>
        </div>

        <div class="card shadow border-0">
            <div class="card-header">
                <h5 class="m-0">Informasi Proyek dan Anggaran</h5>
            </div>
            <div class="card-body">
                <form action="../actions/editProgjaAction.php" method="POST"> 
                    
                    <input type="hidden" name="id_progja" value="<?php echo $id_progja; ?>"> 
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_proker" class="form-label">Nama Program Kerja</label>
                                <input type="text" class="form-control" id="nama_proker" name="nama_progja" required placeholder="Contoh: PJTD Angkatan XI"
                                       value="<?php echo htmlspecialchars($proker_details['nama_progja']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="divisi_induk" class="form-label">Divisi Induk/Pengelola</label>
                                <select class="form-select" id="divisi_induk" name="divisi_induk" required>
                                    <option value="" disabled>Pilih Divisi</option>
                                    <?php foreach ($divisi_list as $divisi): ?>
                                        <option value="<?php echo htmlspecialchars($divisi); ?>" 
                                            <?php echo ($proker_details['divisi_induk'] == $divisi) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($divisi); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="ketua_panitia" class="form-label">Ketua Panitia (PJ)</label>
                                <input type="text" class="form-control" id="ketua_panitia" name="ketua_panitia" required placeholder="Nama Ketua Panitia"
                                       value="<?php echo htmlspecialchars($proker_details['ketua_panitia']); ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="anggaran" class="form-label">Anggaran Biaya (Rp)</label>
                                <input type="number" class="form-control" id="anggaran" name="anggaran" required placeholder="Contoh: 1500000"
                                       value="<?php echo htmlspecialchars($proker_details['anggaran']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="target_selesai" class="form-label">Target Tanggal Selesai</label>
                                <input type="date" class="form-control" id="target_selesai" name="target_selesai" required
                                       value="<?php echo htmlspecialchars($proker_details['target_selesai']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="realisasi_tanggal" class="form-label">Tanggal Realisasi (Opsional)</label>
                                <input type="date" class="form-control" id="realisasi_tanggal" name="realisasi_tanggal"
                                       value="<?php echo ($proker_details['realisasi_tanggal'] !== 'N/A') ? htmlspecialchars($proker_details['realisasi_tanggal']) : ''; ?>">
                                <small class="form-text text-muted">Isi hanya jika sudah selesai. Kosongkan jika belum.</small>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Belum Selesai" <?php echo ($proker_details['status'] == 'Belum Selesai') ? 'selected' : ''; ?>>Belum Selesai</option>
                                    <option value="Selesai" <?php echo ($proker_details['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi_lengkap" class="form-label">Deskripsi Lengkap Program Kerja</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_progja" rows="3" required placeholder="Jelaskan tujuan, ruang lingkup, dan rangkaian acara secara singkat."><?php echo htmlspecialchars($proker_details['deskripsi_progja']); ?></textarea>
                    </div>

                    <h5 class="mt-5 mb-3 text-primary border-bottom pb-2">Susunan Kepanitiaan (Edit)</h5>
                    <p class="text-secondary">Tambahkan atau hapus anggota panitia untuk proyek ini.</p>

                    <div id="panitia_container" class="mb-3">
                        <?php 
                        // Cek apakah ada data panitia yang dimuat
                        if (!empty($list_panitia)): 
                            foreach ($list_panitia as $anggota): 
                                $selected_jabatan = $anggota['jabatan'];
                                $selected_bidang = htmlspecialchars($anggota['bidang']);
                        ?>
                            <div class="row g-2 mb-2 panitia-row border p-2 rounded">
                                <div class="col-md-3">
                                    <select class="form-select" name="panitia_jabatan[]" required>
                                        <option value="" disabled>Jabatan...</option>
                                        <option value="Sekretaris Panitia" <?php echo ($selected_jabatan == 'Sekretaris Panitia') ? 'selected' : ''; ?>>Sekretaris Panitia</option>
                                        <option value="Bendahara Panitia" <?php echo ($selected_jabatan == 'Bendahara Panitia') ? 'selected' : ''; ?>>Bendahara Panitia</option>
                                        <option value="Koordinator" <?php echo ($selected_jabatan == 'Koordinator') ? 'selected' : ''; ?>>Koordinator Bidang</option>
                                        <option value="Anggota" <?php echo ($selected_jabatan == 'Anggota') ? 'selected' : ''; ?>>Anggota Bidang</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="panitia_bidang[]" placeholder="Bidang (Contoh: Acara, Inti)" required
                                           value="<?php echo $selected_bidang; ?>">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="panitia_nama[]" placeholder="Nama Anggota" required
                                           value="<?php echo htmlspecialchars($anggota['nama']); ?>">
                                </div>
                                <div class="col-md-1 d-grid">
                                    <button type="button" class="btn btn-danger btn-remove-panitia">Hapus</button>
                                </div>
                            </div>
                        <?php endforeach; 
                        else: // Tampilkan satu baris kosong jika tidak ada panitia ?>
                           <div class="row g-2 mb-2 panitia-row border p-2 rounded">
                                <div class="col-md-3">
                                    <select class="form-select" name="panitia_jabatan[]" required>
                                        <option value="" selected disabled>Jabatan...</option>
                                        <option value="Sekretaris Panitia">Sekretaris Panitia</option>
                                        <option value="Bendahara Panitia">Bendahara Panitia</option>
                                        <option value="Koordinator">Koordinator Bidang</option>
                                        <option value="Anggota">Anggota Bidang</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="panitia_bidang[]" placeholder="Bidang (Contoh: Acara, Inti)" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="panitia_nama[]" placeholder="Nama Anggota" required>
                                </div>
                                <div class="col-md-1 d-grid">
                                    <button type="button" class="btn btn-danger btn-remove-panitia">Hapus</button>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                    
                    <button type="button" id="add_panitia_btn" class="btn btn-outline-secondary mt-3">
                        <i class="bi bi-plus-circle"></i> Tambah Anggota Panitia
                    </button>

                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" name="update" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-repeat"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CLIENT-SIDE JAVASCRIPT UNTUK MENAMBAH/MENGHAPUS BARIS PANITIA
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('panitia_container');
            const addButton = document.getElementById('add_panitia_btn');
            
            const template = `
                <div class="row g-2 mb-2 panitia-row border p-2 rounded">
                    <div class="col-md-3">
                        <select class="form-select" name="panitia_jabatan[]" required>
                            <option value="" selected disabled>Jabatan...</option>
                            <option value="Sekretaris Panitia">Sekretaris Panitia</option>
                            <option value="Bendahara Panitia">Bendahara Panitia</option>
                            <option value="Koordinator">Koordinator Bidang</option>
                            <option value="Anggota">Anggota Bidang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="panitia_bidang[]" placeholder="Bidang (Contoh: Acara, Inti)" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="panitia_nama[]" placeholder="Nama Anggota" required>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-danger btn-remove-panitia">Hapus</button>
                    </div>
                </div>
            `;

            // Fungsi untuk menghapus baris panitia
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-remove-panitia')) {
                    const row = e.target.closest('.panitia-row');
                    // Hanya izinkan penghapusan jika ada lebih dari 1 baris
                    if (container.children.length > 1) {
                         row.remove();
                    } else {
                        // Menggunakan custom modal/message box jika diperlukan, tapi saat ini menggunakan alert sesuai permintaan user sebelumnya
                        alert("Minimal harus ada satu anggota panitia yang terdaftar.");
                    }
                }
            });

            // Fungsi untuk menambahkan baris panitia
            addButton.addEventListener('click', function() {
                container.insertAdjacentHTML('beforeend', template);
            });
        });
    </script>
</body>
</html>