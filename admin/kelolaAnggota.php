<?php
// kelolaAnggota.php

session_start();

// Cek Otorisasi:
// 1. Pastikan sudah login.
// 2. Pastikan role adalah 'admin'.
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    // PERBAIKAN PATH: Redirect ke halaman login di pages/
    header("Location: ../pages/login.php");
    exit;
}

// Include the database connection file (Naik satu level dari admin/ ke includes/)
require_once("../includes/dbConnection.php");

// Fetch data in asscending order (lastest entry first)
$result = mysqli_query($mysqli, "SELECT * FROM pengguna ORDER BY id_pengguna ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Anggota | Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/style.css"> 
    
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
            color: var(--neraca-text-light);
        }
        
        /* Heading dan Teks Umum */
        h2, .lead, .text-dark, .text-secondary {
            color: var(--neraca-text-light) !important;
        }

        /* Card (Untuk mengelola background kontainer data) */
        .card {
            background-color: var(--neraca-light-dark) !important;
            border: 1px solid #343a40;
            color: var(--neraca-text-light);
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
        
        /* FIX: Menjamin teks di semua sel tabel berwarna terang */
        .table tbody td {
            color: var(--neraca-text-light) !important;
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #1a1a1a; /* Baris ganjil lebih gelap dari card */
        }
        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: var(--neraca-light-dark); /* Baris genap seperti card background */
        }
        .table-hover > tbody > tr:hover > * {
            background-color: #343a40; /* Hover effect */
            color: var(--neraca-orange) !important; /* Warna oranye saat hover */
        }
        .table > :not(caption) > * > * {
            border-color: #343a40; /* Warna border antar sel */
        }

        /* Teks Hash Password */
        code {
            color: #ADB5BD !important; 
        }

        /* Badge Role */
        .badge.bg-danger {
            background-color: var(--neraca-orange) !important;
            color: var(--neraca-text-dark) !important;
        }
        .badge.bg-primary {
            background-color: #007bff !important; 
            color: white !important;
        }
        
        /* Button Aksi (Tambah Pengguna) */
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

        /* Button Edit */
        .btn-warning {
            background-color: #FFC107; 
            border-color: #FFC107;
            color: var(--neraca-text-dark); 
        }
        /* Button Delete */
        .btn-danger {
            background-color: #DC3545; 
            border-color: #DC3545;
            color: var(--neraca-text-light); 
        }
        
    </style>
</head>

<body class="d-flex flex-column min-vh-100 neraca-dark-body"> 
    <?php include '../includes/navbarAdmin.php'; ?> <div class="container my-5 flex-grow-1">
        <h2 class="mb-4">Manajemen Akun Anggota</h2> 
        <p class="lead">Halaman ini digunakan untuk melihat, menambah, mengubah, dan menghapus data pengguna.</p>
        
        <div class="mb-3">
            <a href="../pages/register.php" class="btn btn-primary">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
            </a>
        </div>
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive"> 
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark"> 
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Password (Di-Hash)</th>
                                <th scope="col">Role</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Cek apakah hasil query valid
                            if ($result && mysqli_num_rows($result) > 0) {
                                // Reset pointer for loop
                                mysqli_data_seek($result, 0); 

                                while ($res = mysqli_fetch_assoc($result)) {
                                    // Menentukan kelas badge berdasarkan role
                                    $role_class = $res['role'] === 'admin' ? 'badge bg-danger' : 'badge bg-primary';
                                    
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($res['id_pengguna']) . "</td>";
                                    echo "<td>" . htmlspecialchars($res['nama']) . "</td>";
                                    // Menggunakan tag <code> dengan teks yang sedikit lebih redup
                                    echo "<td><code>" . htmlspecialchars($res['password']) . "</code></td>"; 
                                    echo "<td><span class='{$role_class}'>" . htmlspecialchars($res['role']) . "</span></td>"; 
                                    echo "<td>
                                            <a href=\"edit.php?id=" . $res['id_pengguna'] . "\" class='btn btn-sm btn-warning me-2'><i class='bi bi-pencil'></i> Edit</a>
                                            <a href=\"delete.php?id=" . $res['id_pengguna'] . "\" class='btn btn-sm btn-danger' onClick=\"return confirm('Apakah Anda yakin ingin menghapus pengguna " . htmlspecialchars($res['nama']) . "?')\"><i class='bi bi-trash'></i> Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                // Jika tidak ada data atau query gagal
                                echo "<tr><td colspan='5' class='text-center' style='color: #ADB5BD !important;'>Tidak ada data pengguna ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mb-5"></div>
        
    </div>

    <?php include '../includes/footer.php'; ?> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>