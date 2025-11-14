<?php
// inputProgja.php
session_start();

// Cek Otorisasi
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
// Data dummy untuk dropdown Divisi (Divisi Induk tetap menggunakan select)
$divisi_list = ['Litbang', 'Redaksi', 'Organisasi', 'Kreatif', 'Humas', 'Keuangan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Program Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        
        h2, .form-label {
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
        .text-secondary {
            color: #ADB5BD !important;
        }

        /* Sub-judul Aksen */
        .text-primary, .border-bottom {
            color: var(--neraca-orange) !important;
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
    </style>
</head>
<body>
    
    <?php include '../includes/navbarAdmin.php'; ?>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Input Program Kerja Baru</h2>
            <a href="kelolaProgja.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Progja
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-header">
                <h5 class="m-0">Informasi Proyek dan Anggaran</h5>
            </div>
            <div class="card-body">
                <form action="../actions/addProgjaAction.php" method="POST">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_proker" class="form-label">Nama Program Kerja</label>
                                <input type="text" class="form-control" id="nama_proker" name="nama_proker" required placeholder="Contoh: PJTD Angkatan XI">
                            </div>
                            
                            <div class="mb-3">
                                <label for="divisi_induk" class="form-label">Divisi Induk/Pengelola</label>
                                <select class="form-select" id="divisi_induk" name="divisi_induk" required>
                                    <option value="" selected disabled>Pilih Divisi</option>
                                    <?php foreach ($divisi_list as $divisi): ?>
                                        <option value="<?php echo htmlspecialchars($divisi); ?>"><?php echo htmlspecialchars($divisi); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="ketua_panitia" class="form-label">Ketua Panitia (PJ)</label>
                                <input type="text" class="form-control" id="ketua_panitia" name="ketua_panitia" required placeholder="Nama Ketua Panitia">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="anggaran" class="form-label">Anggaran Biaya (Rp)</label>
                                <input type="number" class="form-control" id="anggaran" name="anggaran" required placeholder="Contoh: 1500000">
                            </div>
                            
                            <div class="mb-3">
                                <label for="target_selesai" class="form-label">Target Tanggal Selesai</label>
                                <input type="date" class="form-control" id="target_selesai" name="target_selesai" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status Awal</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Belum Selesai" selected>Belum Selesai</option>
                                    <option value="Selesai">Selesai (Jika ini adalah data lama)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi_lengkap" class="form-label">Deskripsi Lengkap Program Kerja</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="3" placeholder="Jelaskan tujuan, ruang lingkup, dan rangkaian acara secara singkat." required></textarea>
                    </div>

                    <h5 class="mt-5 mb-3 text-primary border-bottom pb-2">Susunan Kepanitiaan (Inti & Bidang)</h5>
                    <p class="text-secondary">Ketua Panitia sudah tercatat di atas. Isi data untuk Sekretaris, Bendahara, dan Koordinator Bidang lainnya.</p>

                    <div id="panitia_container" class="mb-3">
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
                    </div>
                    
                    <button type="button" id="add_panitia_btn" class="btn btn-outline-secondary mt-3">
                        <i class="bi bi-plus-circle"></i> Tambah Anggota Panitia
                    </button>

                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save-fill"></i> Simpan Program Kerja
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CLIENT-SIDE JAVASCRIPT UNTUK MENAMBAH BARIS PANITIA (Prototipe)
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('panitia_container');
            const addButton = document.getElementById('add_panitia_btn');
            
            // Perbarui template untuk menggunakan INPUT TEXT untuk Bidang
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
                    // Hanya izinkan penghapusan jika ada lebih dari 1 baris
                    if (container.children.length > 1) {
                         e.target.closest('.panitia-row').remove();
                    } else {
                        alert("Minimal harus ada satu anggota panitia yang terdaftar.");
                    }
                }
            });

            // Fungsi untuk menambahkan baris panitia
            addButton.addEventListener('click', function() {
                container.insertAdjacentHTML('beforeend', template);
            });
            
            // Hapus baris default saat halaman dimuat (untuk memulai dari nol)
            const initialRow = container.querySelector('.panitia-row');
            if (initialRow) {
                // Biarkan baris pertama saja yang ada
            }
        });
    </script>
</body>
</html>