<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Transaksi Kas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        
        h2, .form-label, .form-check-label {
            color: var(--neraca-text-light) !important;
        }

        /* Card (Abu-abu Gelap + Teks Putih) */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
        }
        .card-header {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
            font-weight: 700;
        }
        .card-header h5 {
            color: var(--neraca-text-dark) !important;
        }

        /* Input Form */
        .form-control, .form-select, textarea {
            background-color: var(--neraca-input-bg);
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        .form-control:focus, .form-select:focus, textarea:focus {
            background-color: var(--neraca-input-bg);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-light);
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.4);
        }
        
        /* Placeholder Color (Perbaikan Visibilitas) */
        ::placeholder {
            color: #B0B0B0 !important;
            opacity: 1; 
        }

        /* Radio Button (Teks Putih) */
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
            color: var(--neraca-text-light);
        }

        /* Teks Danger (Bintang wajib diisi) */
        .text-danger {
            color: #dc3545 !important;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <a href="kas.php" class="btn btn-secondary mb-3">Kembali ke Daftar Kas</a>
    
    <h2 class="mb-4">Formulir Transaksi Kas</h2>

    <div class="card shadow">
        <div class="card-header">
            <h5 class="m-0">Input Data Transaksi Baru</h5>
        </div>
        <div class="card-body">
            <form action="../actions/addKasAction.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Transaksi <span class="text-danger">*</span></label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kas" id="kas_masuk" value="masuk" checked>
                        <label class="form-check-label" for="kas_masuk">Kas Masuk</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kas" id="kas_keluar" value="keluar">
                       <label class="form-check-label" for="kas_keluar">Kas Keluar</label>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" required>
                </div>

                <div class="mb-3">
                    <label for="nama_anggota" class="form-label">Nama Anggota (Opsional)</label>
                    <input type="text" class="form-control" id="nama_anggota" name="nama_anggota" placeholder="Diisi jika Kas Masuk dari Anggota">
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan/Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required placeholder="Contoh: Iuran Wajib Bulanan / Pembelian Kertas A4"></textarea>
                </div>

                <div class="mb-3">
                    <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="nominal" name="nominal" placeholder="Contoh: 1500000" required>
                </div>

                <div class="mb-3">
                    <label for="divisi" class="form-label">Divisi (Penginput/Penanggung Jawab) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="divisi" name="divisi" placeholder="Contoh: Keuangan" required>
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>