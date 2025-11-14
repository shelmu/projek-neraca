<?php
// editKasAction.php - Logika untuk memproses update data transaksi

// 1. Sertakan file koneksi database (Naik dua level dari actions/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Cek apakah form sudah disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pastikan ID Kas ada, karena ini adalah operasi EDIT/UPDATE
    if (!isset($_POST['id_kas']) || empty($_POST['id_kas'])) {
        // PERBAIKAN PATH: Redirect ke halaman kas di folder admin/
        header("Location: ../admin/kas.php?error=no_id_for_update");
        exit;
    }

    // 3. Ambil dan bersihkan data dari form
    
    // ID Kas (Wajib ada untuk UPDATE)
    $id_kas            = (int)$_POST['id_kas'];
    
    $tanggal_transaksi = mysqli_real_escape_string($mysqli, $_POST['tanggal_transaksi']);
    $jenis_kas         = mysqli_real_escape_string($mysqli, $_POST['jenis_kas']);
    
    // Nama Anggota (Opsional): Gunakan NULL jika kolom input kosong
    $nama_anggota_raw  = trim($_POST['nama_anggota']);
    // Format string untuk SQL, menggunakan NULL jika input kosong
    $nama_anggota      = !empty($nama_anggota_raw) ? "'" . mysqli_real_escape_string($mysqli, $nama_anggota_raw) . "'" : "NULL";
    
    $keterangan        = mysqli_real_escape_string($mysqli, $_POST['keterangan']);
    
    // Pastikan nominal adalah integer
    $nominal_raw       = filter_var($_POST['nominal'], FILTER_SANITIZE_NUMBER_INT);
    $nominal           = (int)$nominal_raw;
    
    $divisi            = mysqli_real_escape_string($mysqli, $_POST['divisi']);

    // 4. Query SQL untuk UPDATE data di tabel 'kas'
    $query = "UPDATE kas SET 
                tanggal_transaksi = '$tanggal_transaksi', 
                jenis = '$jenis_kas', 
                nama_anggota = $nama_anggota, 
                deskripsi = '$keterangan', 
                nominal = $nominal, 
                divisi = '$divisi'
              WHERE id_kas = $id_kas";

    // 5. Eksekusi query
    if (mysqli_query($mysqli, $query)) {
        // PERBAIKAN PATH: Redirect ke halaman daftar kas di folder admin/
        header("Location: ../admin/kas.php?status=diperbarui");
        exit;
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: Gagal memperbarui data transaksi.<br>Query: " . $query . "<br>Error: " . mysqli_error($mysqli);
    }
    
    // 6. Tutup koneksi
    mysqli_close($mysqli);
} else {
    // PERBAIKAN PATH: Jika diakses langsung tanpa POST, redirect kembali ke halaman kas di folder admin/
    header("Location: ../admin/kas.php");
    exit;
}
?>