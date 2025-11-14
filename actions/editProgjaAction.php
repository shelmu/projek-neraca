<?php
// editProgjaAction.php - Logika untuk memproses update data Program Kerja dan Panitia

// Sertakan file koneksi database (Naik dua level dari actions/ ke includes/)
include_once("../includes/dbConnection.php");

// Pastikan koneksi berhasil dibuat
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek apakah data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Ambil dan Amankan Data Utama Progja ---
    
    // ID Progja wajib ada untuk UPDATE
    $id_progja         = (int)$_POST['id_progja'];
    
    // Ambil dan bersihkan data utama
    $nama_progja       = mysqli_real_escape_string($mysqli, $_POST['nama_progja']);
    $divisi_induk      = mysqli_real_escape_string($mysqli, $_POST['divisi_induk']);
    $ketua_panitia     = mysqli_real_escape_string($mysqli, $_POST['ketua_panitia']);
    $anggaran          = (int)$_POST['anggaran'];
    $target_selesai    = mysqli_real_escape_string($mysqli, $_POST['target_selesai']); 
    
    // Jika realisasi_tanggal kosong, set sebagai 'N/A'
    $realisasi_tanggal = empty($_POST['realisasi_tanggal']) ? 'N/A' : mysqli_real_escape_string($mysqli, $_POST['realisasi_tanggal']); 
    
    $status            = mysqli_real_escape_string($mysqli, $_POST['status']);
    $deskripsi_progja  = mysqli_real_escape_string($mysqli, $_POST['deskripsi_progja']);

    // Pastikan ID valid
    if ($id_progja <= 0) {
        // PERBAIKAN PATH: Redirect ke halaman admin/kelolaProgja.php
        header("Location: ../admin/kelolaProgja.php?error=invalid_id");
        exit;
    }

    // --- 2. Mulai Transaksi ---
    mysqli_begin_transaction($mysqli);
    $all_success = true;
    $error_message = ""; // Inisialisasi pesan error

    // 2a. QUERY UPDATE data ke tabel program_kerja
    $query_update_progja = "
        UPDATE program_kerja SET 
            nama_progja = '$nama_progja', 
            divisi_induk = '$divisi_induk', 
            anggaran = $anggaran, 
            target_selesai = '$target_selesai', 
            realisasi_tanggal = '$realisasi_tanggal', 
            status = '$status', 
            deskripsi_progja = '$deskripsi_progja', 
            ketua_panitia = '$ketua_panitia'
        WHERE id_progja = $id_progja
    ";

    if (!mysqli_query($mysqli, $query_update_progja)) {
        $all_success = false;
        $error_message = "Gagal memperbarui Program Kerja utama.";
    }

    // --- 3. Hapus Panitia Lama dan Masukkan Panitia Baru ---

    if ($all_success) {
        // 3a. DELETE semua panitia lama terkait ID ini
        $query_delete_panitia = "DELETE FROM panitia_detail WHERE id_progja = $id_progja";
        
        if (!mysqli_query($mysqli, $query_delete_panitia)) {
            $all_success = false;
            $error_message = "Gagal menghapus panitia lama.";
        }
    }
    
    // 3b. LOOP dan INSERT Panitia Baru
    if ($all_success) {
        // Cek keberadaan data panitia
        $jabatan_array = $_POST['panitia_jabatan'] ?? [];
        $bidang_array = $_POST['panitia_bidang'] ?? [];
        $nama_array = $_POST['panitia_nama'] ?? [];
        
        $values_panitia = [];

        // Loop melalui setiap baris input panitia yang dikirimkan
        foreach ($nama_array as $index => $nama_panitia) {
            
            $jabatan = mysqli_real_escape_string($mysqli, $jabatan_array[$index]);
            $bidang = mysqli_real_escape_string($mysqli, $bidang_array[$index]);
            $nama_panitia_clean = mysqli_real_escape_string($mysqli, trim($nama_panitia));

            if (!empty($nama_panitia_clean)) {
                $values_panitia[] = "($id_progja, '$nama_panitia_clean', '$jabatan', '$bidang')";
            }
        }
        
        // Eksekusi INSERT Panitia jika ada data panitia baru
        if (!empty($values_panitia)) {
            $query_insert_panitia = "
                INSERT INTO panitia_detail (id_progja, nama, jabatan, bidang) 
                VALUES " . implode(', ', $values_panitia);
            
            if (!mysqli_query($mysqli, $query_insert_panitia)) {
                $all_success = false;
                $error_message = "Gagal menyimpan detail panitia baru.";
            }
        }
        // Jika values_panitia kosong, DELETE di langkah 3a sudah cukup.
    }
    
    // --- 4. Commit atau Rollback Transaksi ---
    
    if ($all_success) {
        mysqli_commit($mysqli);
        // PERBAIKAN PATH: Redirect ke halaman admin/kelolaProgja.php
        header("Location: ../admin/kelolaProgja.php?status=diperbarui");
        exit;
    } else {
        mysqli_rollback($mysqli);
        // Tampilkan error atau redirect dengan pesan error
        die("Error Transaksi: " . $error_message . " Query: " . mysqli_error($mysqli));
    }
    
    mysqli_close($mysqli);

} else {
    // PERBAIKAN PATH: Jika diakses tanpa metode POST
    header("Location: ../admin/kelolaProgja.php");
    exit;
}
?>