<?php
session_start();
// Otorisasi: HANYA ADMIN yang boleh mengakses halaman ini
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    // PERBAIKAN PATH: Redirect ke halaman login di pages/
    header("Location: ../pages/login.php");
    exit;
}

// Sertakan koneksi database (Naik satu level dari admin/ ke includes/)
require_once("../includes/dbConnection.php");

// Dapatkan ID dan Amankan dari akses langsung tanpa ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // PATH TETAP: kelolaAnggota.php ada di folder yang sama (admin/)
    header("Location: kelolaAnggota.php"); 
    exit;
}

$id = $_GET['id'];

// Menggunakan Prepared Statement untuk SELECT (lebih aman)
$sql = "SELECT nama, password, role FROM pengguna WHERE id_pengguna = ?";
$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    // PATH TETAP: kelolaAnggota.php ada di folder yang sama (admin/)
    header("Location: kelolaAnggota.php?error=notfound"); 
    exit;
}

$resultData = mysqli_fetch_assoc($result);
$nama = $resultData['nama'];
$role = $resultData['role']; // Ambil role yang sudah ada

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pengguna</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/style.css"> <style>
        /* Palet Warna Kustom NERACA */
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
        }
        
        /* Heading dan Teks Umum */
        h2, p {
            color: var(--neraca-text-light) !important;
        }

        /* Card (Abu-abu Gelap + Teks Putih) */
        .card {
            background-color: var(--neraca-light-dark);
            border: 1px solid #343a40;
        }

        /* Label Form */
        .form-label {
            color: #ADB5BD !important; /* Abu-abu terang untuk label */
        }
        
        /* Input Form dan Select */
        .form-control, .form-select {
            background-color: #2c2c2c; /* Input background lebih terang dari card */
            border-color: #495057;
            color: var(--neraca-text-light);
        }
        /* Teks placeholder */
        .form-control::placeholder {
            color: #B0B0B0 !important; /* Placeholder lebih terlihat */
            opacity: 1; 
        }

        .form-control:focus, .form-select:focus {
            background-color: #2c2c2c;
            color: var(--neraca-text-light);
            border-color: var(--neraca-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 140, 0, 0.4);
        }
        
        /* Select Option Styling */
        .form-select option {
            background-color: var(--neraca-light-dark);
            color: var(--neraca-text-light);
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

        /* Button Sekunder (Kembali ke Daftar Anggota) */
        .btn-secondary {
            background-color: #6C757D; 
            border-color: #6C757D;
            color: var(--neraca-text-light);
        }
        .btn-secondary:hover {
            background-color: #5A6268; 
            border-color: #5A6268;
        }
        
        /* FIX: Menambahkan kelas untuk memusatkan kartu */
        .center-card {
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

    </style>
</head>

<body class="d-flex flex-column min-vh-100 neraca-dark-body">
    <?php include '../includes/navbarAdmin.php'; ?> <div class="container my-5 flex-grow-1">
        <h2 class="mb-3 text-center">Edit Data Pengguna: <?php echo htmlspecialchars($nama); ?></h2>
        
        <div class="text-center mb-4">
            <a href="kelolaAnggota.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Anggota
            </a>
        </div>
        
        <div class="center-card">
            <div class="card p-4 shadow-sm border-0">
                <form name="edit" method="post" action="../actions/editAction.php">
                    
                    <div class="mb-3"> 
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="name" id="name" value="<?php echo htmlspecialchars($nama); ?>" required>
                    </div>
                    
                    <div class="mb-3"> 
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="text" class="form-control" name="password" id="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                    </div>
                    
                    <div class="mb-3"> 
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="admin" <?php echo ($role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="anggota" <?php echo ($role == 'anggota') ? 'selected' : ''; ?>>Anggota</option>
                        </select>
                    </div>
                    
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <button type="submit" name="update" class="btn btn-primary mt-3 w-100">
                        <i class="bi bi-pencil-square me-1"></i> Update Data
                    </button>
                </form>
            </div>
        </div>
        <div class="mb-5"></div> 

    </div>
    
    <?php include '../includes/footer.php'; ?> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>