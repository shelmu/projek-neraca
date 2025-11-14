create database test;

use test;

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL auto_increment,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota',
  PRIMARY KEY  (`id_pengguna`)
);

CREATE TABLE kas (
    id_kas INT(11) NOT NULL AUTO_INCREMENT,
    tanggal_transaksi DATE NOT NULL,
    jenis ENUM('masuk', 'keluar') NOT NULL,
    nama_anggota VARCHAR(100) DEFAULT NULL,
    deskripsi TEXT NOT NULL,
    nominal INT(11) NOT NULL,
    divisi VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_kas)
);

CREATE TABLE `program_kerja` (
  `id_progja` int(11) NOT NULL auto_increment,
  `nama_progja` varchar(255) NOT NULL,
  `divisi_induk` varchar(100) NOT NULL,
  `anggaran` int(11) NOT NULL,
  `target_selesai` varchar(20) NOT NULL, 
  `realisasi_tanggal` varchar(20) NOT NULL DEFAULT 'N/A',
  `status` enum('Selesai','Belum Selesai') NOT NULL,
  `deskripsi_progja` text NOT NULL,
  `ketua_panitia` varchar(100) NOT NULL,
  PRIMARY KEY (`id_progja`)
);

CREATE TABLE `panitia_detail` (
  `id_panitia` int(11) NOT NULL auto_increment,
  `id_progja` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `bidang` varchar(100) NOT NULL,
  PRIMARY KEY (`id_panitia`)
);