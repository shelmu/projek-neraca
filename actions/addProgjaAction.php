<?php
// addProgjaAction.php - Memproses form dari addProgja.php untuk menyimpan Program Kerja dan Panitia

// 1. Sertakan file koneksi database (Naik dua level dari actions/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek apakah data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 2. Ambil dan Amankan Data Utama Progja ---
    
    // Ambil dan bersihkan data utama
    $nama_progja       = mysqli_real_escape_string($mysqli, $_POST['nama_proker']);
    $divisi_induk      = mysqli_real_escape_string($mysqli, $_POST['divisi_induk']);
    $ketua_panitia     = mysqli_real_escape_string($mysqli, $_POST['ketua_panitia']);
    $anggaran          = (int)$_POST['anggaran']; // Anggaran dikonversi ke integer
    $target_selesai    = mysqli_real_escape_string($mysqli, $_POST['target_selesai']);
    
    // Jika realisasi_tanggal kosong, set sebagai 'N/A' (sesuai field VARCHAR(50) di DB)
    $realisasi_tanggal = empty($_POST['realisasi_tanggal']) ? 'N/A' : mysqli_real_escape_string($mysqli, $_POST['realisasi_tanggal']); 
    
    $status            = mysqli_real_escape_string($mysqli, $_POST['status']);
    $deskripsi_progja  = mysqli_real_escape_string($mysqli, $_POST['deskripsi_lengkap']);

    // --- 3. Transaksi Database (Program Kerja) ---
    
    // Mulai transaksi untuk memastikan kedua INSERT berhasil
    mysqli_begin_transaction($mysqli);

    // 3a. INSERT data ke tabel program_kerja
    $query_progja = "
        INSERT INTO program_kerja (
            nama_progja, divisi_induk, anggaran, target_selesai, realisasi_tanggal, status, deskripsi_progja, ketua_panitia
        ) VALUES (
            '$nama_progja', '$divisi_induk', $anggaran, '$target_selesai', '$realisasi_tanggal', '$status', '$deskripsi_progja', '$ketua_panitia'
        )
    ";

    if (mysqli_query($mysqli, $query_progja)) {
        // 3b. Ambil ID Program Kerja yang baru saja dimasukkan
        $id_progja = mysqli_insert_id($mysqli);

        // --- 4. Loop dan INSERT Detail Panitia ---
        
        // Cek keberadaan data panitia sebelum looping (untuk menghindari error pada input form yang kosong)
        $jabatan_array = $_POST['panitia_jabatan'] ?? [];
        $bidang_array = $_POST['panitia_bidang'] ?? [];
        $nama_array = $_POST['panitia_nama'] ?? [];
        
        $panitia_sukses = true;
        $values_panitia = [];

        // Loop melalui setiap baris input panitia yang dikirimkan
        foreach ($nama_array as $index => $nama_panitia) {
            
            // Amankan data panitia untuk baris saat ini
            $jabatan = mysqli_real_escape_string($mysqli, $jabatan_array[$index]);
            $bidang = mysqli_real_escape_string($mysqli, $bidang_array[$index]);
            $nama_panitia_clean = mysqli_real_escape_string($mysqli, trim($nama_panitia));

            // Hanya masukkan jika nama anggota tidak kosong
            if (!empty($nama_panitia_clean)) {
                $values_panitia[] = "($id_progja, '$nama_panitia_clean', '$jabatan', '$bidang')";
            }
        }
        
        // 4b. Eksekusi INSERT Panitia jika ada data panitia yang valid
        if (!empty($values_panitia)) {
            $query_panitia = "
                INSERT INTO panitia_detail (id_progja, nama, jabatan, bidang) 
                VALUES " . implode(', ', $values_panitia);
            
            if (!mysqli_query($mysqli, $query_panitia)) {
                $panitia_sukses = false;
            }
        }
        
        // --- 5. Commit atau Rollback ---
        
        if ($panitia_sukses) {
            // Commit jika Progja utama dan semua Panitia berhasil
            mysqli_commit($mysqli);
            // PERBAIKAN PATH: Redirect ke halaman kelola di folder admin/
            header("Location: ../admin/kelolaProgja.php?status=ditambahkan");
            exit;
        } else {
            // Rollback jika INSERT panitia gagal
            mysqli_rollback($mysqli);
            die("Error: Gagal menyimpan detail panitia. Transaksi dibatalkan. " . mysqli_error($mysqli));
        }

    } else {
        // Rollback jika INSERT program_kerja gagal
        mysqli_rollback($mysqli);
        die("Error: Gagal menyimpan Program Kerja utama. " . mysqli_error($mysqli));
    }
    
    mysqli_close($mysqli);
} else {
    // PERBAIKAN PATH: Jika diakses tanpa metode POST, redirect kembali ke form addProgja.php
    header("Location: ../admin/addProgja.php");
    exit;
}
?>