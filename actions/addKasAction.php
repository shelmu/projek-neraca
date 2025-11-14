<?php
// File: actions/addKasAction.php - Logika untuk menangani INSERT Kas baru

// 1. Sertakan file koneksi database (Naik dua level dari actions/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Cek apakah form sudah disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Ambil dan bersihkan data dari form
    $tanggal_transaksi = mysqli_real_escape_string($mysqli, $_POST['tanggal_transaksi']);
    $jenis_kas         = mysqli_real_escape_string($mysqli, $_POST['jenis_kas']);
    
    // Nama Anggota (Opsional): Gunakan NULL jika kolom input kosong
    $nama_anggota_raw  = trim($_POST['nama_anggota']);
    $nama_anggota      = !empty($nama_anggota_raw) ? "'" . mysqli_real_escape_string($mysqli, $nama_anggota_raw) . "'" : "NULL";
    
    $keterangan        = mysqli_real_escape_string($mysqli, $_POST['keterangan']);
    
    // Pastikan nominal adalah integer
    $nominal_raw       = filter_var($_POST['nominal'], FILTER_SANITIZE_NUMBER_INT);
    $nominal           = (int)$nominal_raw;
    
    $divisi            = mysqli_real_escape_string($mysqli, $_POST['divisi']);

    // 4. Query SQL untuk INSERT data baru ke tabel 'kas'
    $query = "INSERT INTO kas (tanggal_transaksi, jenis, nama_anggota, deskripsi, nominal, divisi) 
              VALUES ('$tanggal_transaksi', '$jenis_kas', $nama_anggota, '$keterangan', $nominal, '$divisi')";

    // 5. Eksekusi query
    if (mysqli_query($mysqli, $query)) {
        // PERBAIKAN PATH: Redirect ke halaman daftar kas di folder admin/
        header("Location: ../admin/kas.php?status=ditambahkan");
        exit;
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: Gagal menyimpan data transaksi.<br>Query: " . $query . "<br>Error: " . mysqli_error($mysqli);
    }
    
    // 6. Tutup koneksi
    mysqli_close($mysqli);
} else {
    // PERBAIKAN PATH: Jika diakses langsung tanpa POST, redirect kembali ke form tambah kas di folder admin/
    header("Location: ../admin/addKas.php");
    exit;
}
?>