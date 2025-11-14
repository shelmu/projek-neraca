<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPM NERACA - Lembaga Pers Mahasiswa Polmed</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> 
    

    <style>
        /* Palet Warna Kustom NERACA: Hitam (#121212) dan Oranye (#FF8C00) */
        :root {
            --neraca-dark: #121212;
            --neraca-light-dark: #212529;
            --neraca-orange: #FF8C00;
            --neraca-text-light: #F8F9FA;
            --neraca-text-dark: #000000;
        }

        /* 1. Aturan Dasar untuk Warna Gelap dan Teks Terang */
        body {
            background-color: var(--neraca-dark);
            color: var(--neraca-text-light);
        }
        
        /* Pastikan semua teks yang defaultnya hitam menjadi putih terang */
        h1, h2, h3, h5, p, .lead, .text-dark {
            color: var(--neraca-text-light) !important;
        }

        /* 2. Navbar dan Footer */
        .navbar {
            background-color: var(--neraca-light-dark) !important;
        }
        .navbar-brand, .navbar-nav .nav-link {
            color: var(--neraca-text-light) !important;
        }
        .navbar-nav .nav-link:hover {
            color: var(--neraca-orange) !important;
        }
        .footer {
            background-color: var(--neraca-light-dark) !important;
        }
        .footer a {
             color: var(--neraca-text-light) !important;
        }
        .footer a:hover {
            color: var(--neraca-orange) !important;
        }

        /* 3. Penyesuaian Warna Section Background */
        .hero-section, 
        #about, 
        #galeri, 
        #kontak {
            background-color: var(--neraca-dark) !important;
        }
        
        /* Section bergantian agar sedikit kontras */
        #visi-misi, 
        #produk {
            background-color: var(--neraca-light-dark) !important;
        }

        /* 4. Aksen Oranye dan Button */
        /* Mengubah warna primary Bootstrap menjadi oranye */
        .text-primary {
            color: var(--neraca-orange) !important;
        }

        /* Button Primer (Solid Orange) */
        .btn-primary {
            background-color: var(--neraca-orange);
            border-color: var(--neraca-orange);
            color: var(--neraca-text-dark); /* Teks hitam di atas oranye */
        }
        .btn-primary:hover {
            background-color: #e57f00; /* Oranye sedikit lebih gelap saat hover */
            border-color: #e57f00;
        }

        /* Button Outline (Orange Outline) */
        .btn-outline-primary {
            color: var(--neraca-orange);
            border-color: var(--neraca-orange);
        }
        .btn-outline-primary:hover {
            background-color: var(--neraca-orange);
            color: var(--neraca-text-dark); /* Teks hitam saat di-hover */
        }
        
        /* Icon checks pada Visi & Misi */
        .bi-check-circle-fill {
            color: var(--neraca-orange) !important;
        }

        /* 5. Card untuk Produk */
        .card {
            background-color: var(--neraca-light-dark); 
            border: 1px solid #444 !important; /* Border abu-abu gelap */
        }
        .card-title {
            color: var(--neraca-orange) !important;
        }

        /* 6. Visi Misi Box Border */
        .p-4.rounded.h-100.border {
            border: 1px solid #444 !important;
            background-color: var(--neraca-light-dark);
        }

    </style>
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark"> 
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="assets/logo neraca.jpg" alt="Logo LPM NERACA" class="d-inline-block align-text-top rounded" style="height: 30px; margin-right: 8px;">
                    LPM NERACA
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                        <li class="nav-item"><a class="nav-link" href="#visi-misi">Visi & Misi</a></li>
                        <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                        <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-primary ms-2" href="#">Anggota</a></li> 
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main style="padding-top: 0;"> 
        <section class="hero-section py-5" style="background: var(--neraca-dark);"> 
            <div class="container hero-content" style="max-width: 100%; text-align: center; padding: 50px 0;">
                <p class="lead" style="font-weight: 700;">LEMBAGA PERS MAHASISWA POLMED</p>
                <h1 style="color: var(--neraca-orange) !important;">NERACA: SUARA KRITIS TANPA KOMPROMI.</h1>
                <p class="mb-4">Mengawal kebenaran, menyajikan fakta, dan membangun kesadaran intelektual di kampus.</p>
                <a href="#produk" class="btn btn-lg btn-primary me-3">LIHAT ARTIKEL TERBARU</a> 
                <a href="/pages/login.php" class="btn btn-lg btn-outline-primary">LOGIN ANGGOTA</a>
            </div>
        </section>

        <section id="about" class="py-5 bg-dark"> 
            <div class="container">
                <h2 class="text-center mb-5">Siapa Kami?</h2>
                <div class="row align-items-center">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="assets/logo neraca.jpg" class="img-fluid rounded shadow-sm" alt="Logo LPM NERACA">
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-primary">Pers Mahasiswa Independen</h3>
                        <p class="lead">LPM NERACA adalah media kampus yang berdiri mandiri di bawah Politeknik Negeri Medan. Kami berfungsi sebagai pengawas dan pilar demokrasi di lingkungan kampus.</p>
                        <p>Fokus kami adalah pada investigasi mendalam, liputan isu-isu akademik dan kebijakan, serta pemberdayaan mahasiswa melalui jurnalisme yang bertanggung jawab. Bergabunglah dalam gerakan literasi kritis kami!</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="visi-misi" class="py-5 bg-dark"> 
            <div class="container">
                <h2 class="text-center mb-5">VISI & MISI</h2>
                <div class="row text-center">
                    <div class="col-md-6 mb-4">
                        <div class="p-4 rounded h-100 border">
                            <h3 class="text-primary">VISI</h3>
                            <p>Menjadi lembaga pers mahasiswa yang idealis, independen, dan terpercaya sebagai agen perubahan di Politeknik Negeri Medan.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="p-4 rounded h-100 border">
                            <h3 class="text-primary">MISI</h3>
                            <ul class="list-unstyled text-center">
                                <li><i class="bi bi-check-circle-fill me-2"></i> Mengembangkan budaya berpikir kritis.</li>
                                <li><i class="bi bi-check-circle-fill me-2"></i> Menjembatani aspirasi sivitas akademika.</li>
                                <li><i class="bi bi-check-circle-fill me-2"></i> Menerbitkan produk jurnalistik berkualitas.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="galeri" class="py-5 bg-dark">
            <div class="container">
                <h2 class="text-center mb-5">GALERI LIPUTAN TERBAIK</h2>
                
                <div id="neracaCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#neracaCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#neracaCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#neracaCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>

                    <div class="carousel-inner rounded shadow-sm border">
                        
                        <div class="carousel-item active" data-bs-interval="5000">
                            <img src="assets/pjtd.jpg" class="d-block w-100" alt="Foto Kegiatan 1">
                            <div class="carousel-caption d-none d-md-block bg-dark opacity-75">
                                <h5 class="text-light">Pelatihan Jurnalistik Tingkat Dasar (PJTD)</h5>
                                <p class="text-light">Mencetak jurnalis muda yang berintegritas dan profesional.</p>
                            </div>
                        </div>
                        
                        <div class="carousel-item" data-bs-interval="5000">
                            <img src="assets/aksi.jpg" class="d-block w-100" alt="Foto Kegiatan 2">
                            <div class="carousel-caption d-none d-md-block bg-dark opacity-75">
                                <h5 class="text-light">Liputan Khusus Aksi Mahasiswa</h5>
                                <p class="text-light">Mengabadikan momen penting pergerakan kampus.</p>
                            </div>
                        </div>
                        
                        <div class="carousel-item" data-bs-interval="5000">
                            <img src="assets/wawancara.jpg" class="d-block w-100" alt="Foto Kegiatan 3">
                            <div class="carousel-caption d-none d-md-block bg-dark opacity-75">
                                <h5 class="text-light">Diskusi Publik Redaksi</h5>
                                <p class="text-light">Membahas isu nasional dan implikasinya bagi mahasiswa.</p>
                            </div>
                        </div>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#neracaCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#neracaCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <section id="produk" class="py-5 bg-dark">
            <div class="container text-center">
                <h2 class="mb-5">PRODUK JURNALISTIK</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border">
                            <img src="assets/website.png" class="card-img-top" alt="Portal Berita">
                            <div class="card-body">
                                <h5 class="card-title text-primary">PORTAL BERITA ONLINE</h5>
                                <p class="card-text">Liputan cepat, akurat, dan aktual mengenai dinamika kampus dan isu regional.</p>
                                <a href="#" class="btn btn-outline-primary btn-sm mt-2">Kunjungi Portal</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border">
                            <img src="assets/majalah.png" class="card-img-top" alt="Majalah">
                            <div class="card-body">
                                <h5 class="card-title text-primary">MAJALAH TAHUNAN</h5>
                                <p class="card-text">Publikasi cetak eksklusif yang menyajikan investigasi dan esai mendalam.</p>
                                <a href="#" class="btn btn-outline-primary btn-sm mt-2">Baca Edisi Terbaru</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border">
                            <img src="assets/sosmed.png" class="card-img-top" alt="Media Sosial">
                            <div class="card-body">
                                <h5 class="card-title text-primary">NERACA SOSIAL MEDIA</h5>
                                <p class="card-text">Berita ringan, infografis, dan konten audio-visual yang interaktif.</p>
                                <a href="#" class="btn btn-outline-primary btn-sm mt-2">Ikuti Kami</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="kontak" class="py-5 bg-dark">
            <div class="container text-center">
                <h2 class="mb-4">HUBUNGI KAMI</h2>
                <p class="lead">Tertarik bergabung atau memiliki informasi untuk diliput? Hubungi redaksi kami.</p>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <p class="fs-4 text-primary">Kantor Redaksi</p>
                        <p>Sekretariat UKM Polmed, Jl. Almamater No. 1, Medan.</p>
                    </div>
                    <div class="col-md-4">
                        <p class="fs-4 text-primary">Email</p>
                        <p><a href="mailto:redaksi@lpmneraca.com" class="text-primary">redaksi@lpmneraca.com</a></p>
                    </div>
                    <div class="col-md-4">
                        <p class="fs-4 text-primary">Media Sosial</p>
                        <p><a href="#" class="text-primary me-3">Instagram</a> | <a href="#" class="text-primary">Twitter</a></p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-dark text-light">
        <div class="container py-3">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p class="mb-0">&copy; 2025 LPM NERACA - Politeknik Negeri Medan.</p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <a href="#about" class="text-light mx-2">Tentang</a> | 
                    <a href="#kontak" class="text-light mx-2">Kontak</a> |
                    <a href="#" class="text-light mx-2">Redaksi</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>