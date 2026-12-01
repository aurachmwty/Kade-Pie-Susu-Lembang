<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kade Pie Susu Lembang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --kade-orange: #d35400; --kade-yellow: #f39c12; --kade-blue: #003366; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; scroll-behavior: smooth; }
        .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-kade { background: var(--kade-orange); color: white; border-radius: 30px; transition: all 0.3s; }
        .btn-kade:hover { background: var(--kade-yellow); color: white; transform: translateY(-2px); }
        .btn-outline-kade { border: 2px solid white; color: white; border-radius: 30px; transition: all 0.3s; }
        .btn-outline-kade:hover { background: white; color: var(--kade-orange); transform: translateY(-2px); }
        .text-kade-orange { color: var(--kade-orange); }
        .section-padding { padding: 80px 0; }
        .floating-wa {
            position: fixed; width: 60px; height: 60px; bottom: 40px; right: 40px;
            background-color: #25d366; color: #FFF; border-radius: 50px;
            text-align: center; font-size: 30px; box-shadow: 2px 2px 10px rgba(0,0,0,0.2); z-index: 100;
            transition: transform 0.3s;
        }
        .floating-wa:hover { transform: scale(1.1); }
        
        /* Overlay Hero Section */
        .hero-section {
            position: relative;
            background: url("{{ asset('gambar/index.jpeg') }}") no-repeat center center;
            background-size: cover;
            padding: 140px 0;
            color: white;
        }
        .hero-section::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px); z-index: 1;
        }
        .hero-section .container { position: relative; z-index: 2; }
        
        /* Card Hover Effect */
        .product-card { transition: transform 0.3s, box-shadow 0.3s; border-radius: 15px; overflow: hidden; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        
        /* Mitra Section */
        .mitra-section { background-color: var(--kade-blue); color: white; }
        .icon-box { width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; }
        
        /* Pembatas Banner Statistik */
        .divide-x > div { border-right: 1px solid rgba(255,255,255,0.2); }
        .divide-x > div:last-child { border-right: none; }
        @media (max-width: 768px) {
            .divide-x > div { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 15px; margin-bottom: 15px; }
            .divide-x > div:last-child { border-bottom: none; padding-bottom: 0; margin-bottom: 0; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}" style="color: var(--kade-orange);">
                <img src="{{ asset('gambar/logo pie susu lembang.png') }}" alt="Logo Kade" style="height: 45px; width: auto;" class="me-2">
                <span class="d-none d-sm-inline">Kade Pie Susu Lembang</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link px-3" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#lokasi">Lokasi</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#keuntungan">Keuntungan</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#katalog">Katalog & Harga</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#kemitraan">Kemitraan</a></li>
                </ul>
                <a href="{{ url('/pilih-akses') }}" class="btn btn-kade px-4 py-2 fw-bold shadow-sm">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="beranda" class="hero-section text-center">
        <div class="container">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-star me-1"></i> Oleh-Oleh Khas Lembang Terfavorit</span>
            <h1 class="display-3 fw-bold mb-3">Kelezatan Asli Lembang,<br>Selalu Fresh From Oven.</h1>
            <p class="lead mb-5 mx-auto" style="max-width: 600px;">Nikmati Pie Susu krispi dengan vla lembut yang lumer di mulut. Dibuat dengan bahan premium untuk momen spesial Anda.</p>
            
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <!-- Tombol CTA Pelanggan Ritel -->
                <div class="d-flex flex-column align-items-center">
                    <a href="{{ url('/pilih-akses') }}" class="btn btn-kade btn-lg px-4 py-3 shadow-lg fw-bold w-100">
                        <i class="fas fa-shopping-bag me-2"></i> Pesan Ritel (Diskon 10%)
                    </a>
                    <small class="mt-2 text-white-50 fw-semibold">*Berlaku khusus pelanggan eceran</small>
                </div>
                
                <!-- Tombol CTA Mitra Grosir -->
                <div class="d-flex flex-column align-items-center">
                    <a href="#kemitraan" class="btn btn-outline-kade btn-lg px-4 py-3 shadow-lg fw-bold w-100">
                        <i class="fas fa-handshake me-2"></i> Peluang Kemitraan
                    </a>
                    <small class="mt-2 text-white-50 fw-semibold">*Dapatkan harga khusus grosir</small>
                </div>
            </div>
        </div>
    </header>

    <!-- Banner Statistik Penjualan (Social Proof) -->
    <section class="py-4 shadow-sm" style="background-color: var(--kade-orange); color: white;">
        <div class="container">
            <div class="row text-center divide-x align-items-center justify-content-center">
                <!-- Data 1: Total Penjualan -->
                <div class="col-md-6">
                    <h2 class="fw-bold mb-0">50.000+</h2>
                    <span class="text-white-50 fw-semibold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Box Telah Terjual</span>
                </div>
                
                <!-- Data 2: Jumlah Mitra (Sesuai list toko) -->
                <div class="col-md-6">
                    <h2 class="fw-bold mb-0">40+</h2>
                    <span class="text-white-50 fw-semibold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Mitra Grosir & Toko</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang & Sejarah -->
    <section id="tentang" class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="position-relative">
                        <img src="{{ asset('gambar/tentangkami.PNG') }}" class="img-fluid rounded-4 shadow-lg" alt="Tentang Kade Pie Susu">
                        <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-3 shadow m-3 d-flex align-items-center">
                            <i class="fas fa-certificate fa-2x text-success me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">100% Halal</h6>
                                <small class="text-muted">Teruji & Higienis</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 ps-md-5">
                    <h6 class="text-warning fw-bold text-uppercase tracking-wide">Cerita Kami</h6>
                    <h2 class="fw-bold mb-4 display-6">Perjalanan Manis Kade Pie Susu Sejak 2022</h2>
                    <p class="lead text-muted">Menghadirkan cita rasa autentik dan kehangatan di setiap gigitan sejak tahun 2022.</p>
                    <p class="mb-4">Kade Pie Susu bermula dari dedikasi untuk menyajikan oleh-oleh khas dengan kualitas bahan premium yang selalu <em>fresh</em>. Ribuan box telah kami kirimkan ke berbagai daerah, dan kepercayaan pelanggan adalah motivasi terbesar kami untuk terus berkembang menjadi pilihan utama keluarga dan wisatawan.</p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-bullseye fa-2x text-primary me-3 mt-1"></i>
                                <div>
                                    <h5 class="fw-bold">Visi Kami</h5>
                                    <p class="text-muted small">Menjadi ikon produk makanan asli Bandung yang unggul.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-rocket fa-2x text-warning me-3 mt-1"></i>
                                <div>
                                    <h5 class="fw-bold">Misi Kami</h5>
                                    <p class="text-muted small">Inovasi rasa, SDM kompeten, dan standar higienis tertinggi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Official Store & Maps -->
    <section id="lokasi" class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-warning fw-bold text-uppercase">Lokasi Kami</h6>
                <h3 class="fw-bold">Kunjungi Official Store Kami</h3>
                <p class="text-muted">Semua pesanan online Anda diproduksi segar setiap hari. Anda juga dapat berbelanja atau mengambil pesanan langsung di toko fisik kami.</p>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center" style="background-color: #f8f9fa;">
                        <i class="fas fa-store fa-3x text-kade-orange mb-3"></i>
                        <h5 class="fw-bold">Toko Kade Ciwastra</h5>
                        <p class="text-muted small">Pusat layanan pelanggan retail kami yang nyaman dengan beragam varian lengkap.</p>
                        <a href="https://maps.app.goo.gl/MnFvjbpM1LnFNBQW7" target="_blank" class="btn btn-outline-dark rounded-pill mt-auto">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm h-100 rounded-4 p-4 text-center" style="background-color: #f8f9fa;">
                        <i class="fas fa-store-alt fa-3x text-kade-orange mb-3"></i>
                        <h5 class="fw-bold">Toko Kade Bojongsoang</h5>
                        <p class="text-muted small">Cabang resmi kami untuk melayani kebutuhan Anda dengan standar kualitas yang sama.</p>
                        <a href="https://maps.app.goo.gl/phMMeiQzhLpjvnfy9" target="_blank" class="btn btn-outline-dark rounded-pill mt-auto">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keuntungan Belanja Retail -->
    <section id="keuntungan" class="py-5 bg-light border-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-warning fw-bold text-uppercase">Kenapa Beli di Sini?</h6>
                <h3 class="fw-bold">Keuntungan Belanja Retail Langsung via Website</h3>
                <p class="text-muted">Kami merancang sistem ini untuk memberikan pengalaman berbelanja yang jauh lebih baik daripada di marketplace.</p>
            </div>
            <div class="row g-4 text-center justify-content-center">
                <div class="col-md-4 col-sm-6">
                    <div class="p-3">
                        <i class="fas fa-hand-holding-dollar fa-3x text-kade-orange mb-3"></i>
                        <h5 class="fw-bold">Bebas Biaya Admin</h5>
                        <p class="text-muted small">Tanpa potongan biaya layanan platform 6-10% seperti di aplikasi marketplace. Harga yang Anda lihat adalah harga asli yang Anda bayar.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="p-3">
                        <i class="fas fa-tags fa-3x text-kade-orange mb-3"></i>
                        <h5 class="fw-bold">Diskon Langsung 10%</h5>
                        <p class="text-muted small">Nikmati potongan harga langsung sebesar 10% khusus untuk transaksi retail Anda saat mendaftar di website resmi ini.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="p-3">
                        <i class="fas fa-id-card fa-3x text-kade-orange mb-3"></i>
                        <h5 class="fw-bold">Program Membership</h5>
                        <p class="text-muted small">Kumpulkan poin dari setiap transaksi. Nikmati promo khusus member, kemudahan melacak pesanan, hingga penawaran spesial lainnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Produk (Dengan Harga Retail) -->
    <section id="katalog" class="section-padding bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-warning fw-bold text-uppercase">Pilihan Rasa & Harga Retail</h6>
                <h2 class="fw-bold display-6 mb-3">Katalog Varian Produk</h2>
                <p class="text-muted">Telah dipercaya dan dipesan puluhan ribu pelanggan. Transparan tanpa biaya admin tersembunyi.</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <!-- Original -->
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card border-0 shadow-sm h-100 position-relative">
                        <img src="{{ asset('gambar/original.png') }}" class="card-img-top" alt="Original">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2">Rasa Original</h5>
                            <p class="text-muted small mb-3 flex-grow-1">Susu spesial khas Lembang dengan vla yang lembut.</p>
                            
                            <!-- Box Harga Retail -->
                            <div class="bg-light rounded-3 p-3 mb-0 border">
                                <span class="text-decoration-line-through text-muted small">Rp 24.000</span>
                                <span class="fw-bold text-kade-orange d-block fs-4 mb-1">Rp 21.600 <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ box</small></span>
                                <span class="badge bg-danger" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i>Diskon 10% Retail</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cokelat -->
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card border-0 shadow-sm h-100 position-relative">
                        <span class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 m-3 rounded-pill fw-bold" style="z-index: 2; font-size: 0.8rem;"><i class="fas fa-thumbs-up me-1"></i> Favorit Anak</span>
                        <img src="{{ asset('gambar/coklat.png') }}" class="card-img-top" alt="Coklat">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2">Cokelat Premium</h5>
                            <p class="text-muted small mb-3 flex-grow-1">Lumeran cokelat pekat yang lezat di setiap gigitan.</p>
                            
                            <!-- Box Harga Retail -->
                            <div class="bg-light rounded-3 p-3 mb-0 border">
                                <span class="text-decoration-line-through text-muted small">Rp 24.000</span>
                                <span class="fw-bold text-kade-orange d-block fs-4 mb-1">Rp 21.600 <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ box</small></span>
                                <span class="badge bg-danger" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i>Diskon 10% Retail</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keju -->
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card border-0 shadow-sm h-100">
                        <img src="{{ asset('gambar/keju.png') }}" class="card-img-top" alt="Keju">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2">Rasa Keju</h5>
                            <p class="text-muted small mb-3 flex-grow-1">Perpaduan gurihnya keju pilihan dengan manisnya susu.</p>
                            
                            <!-- Box Harga Retail -->
                            <div class="bg-light rounded-3 p-3 mb-0 border">
                                <span class="text-decoration-line-through text-muted small">Rp 24.000</span>
                                <span class="fw-bold text-kade-orange d-block fs-4 mb-1">Rp 21.600 <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ box</small></span>
                                <span class="badge bg-danger" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i>Diskon 10% Retail</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matcha -->
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card border-0 shadow-sm h-100">
                        <img src="{{ asset('gambar/matcha.png') }}" class="card-img-top" alt="Matcha">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2">Matcha Premium</h5>
                            <p class="text-muted small mb-3 flex-grow-1">Sensasi teh hijau Jepang dengan kulit pie crunchy.</p>
                            
                            <!-- Box Harga Retail -->
                            <div class="bg-light rounded-3 p-3 mb-0 border">
                                <span class="text-decoration-line-through text-muted small">Rp 24.000</span>
                                <span class="fw-bold text-kade-orange d-block fs-4 mb-1">Rp 21.600 <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ box</small></span>
                                <span class="badge bg-danger" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i>Diskon 10% Retail</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mix -->
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card border-0 shadow-sm h-100">
                        <span class="position-absolute top-0 end-0 bg-danger text-white px-3 py-1 m-3 rounded-pill fw-bold" style="z-index: 2; font-size: 0.8rem;"><i class="fas fa-fire me-1"></i> Best Seller</span>
                        <img src="{{ asset('gambar/mix.png') }}" class="card-img-top" alt="Mix">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2">Rasa Mix</h5>
                            <p class="text-muted small mb-3 flex-grow-1">Bisa nikmati semua varian rasa dalam satu kemasan praktis.</p>
                            
                            <!-- Box Harga Retail -->
                            <div class="bg-light rounded-3 p-3 mb-0 border">
                                <span class="text-decoration-line-through text-muted small">Rp 24.000</span>
                                <span class="fw-bold text-kade-orange d-block fs-4 mb-1">Rp 21.600 <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ box</small></span>
                                <span class="badge bg-danger" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i>Diskon 10% Retail</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="{{ url('/pilih-akses') }}" class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold shadow-sm">
                    Mulai Pesan Sekarang <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Kemitraan & Jaringan Mitra Loyal (Dengan Harga Mitra) -->
    <section id="kemitraan" class="section-padding mitra-section">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h6 class="text-warning fw-bold text-uppercase">B2B Partnership</h6>
                    <h2 class="fw-bold display-6 mb-3">Peluang Kemitraan Bisnis</h2>
                    <p class="lead opacity-75">Bergabunglah bersama puluhan mitra loyal toko kami. Tingkatkan omzet bisnis Anda dengan margin keuntungan yang sangat kompetitif.</p>
                </div>
            </div>
            
            <div class="row g-4 text-center justify-content-center mb-5">
                <!-- Highlight Harga Mitra -->
                <div class="col-md-4">
                    <div class="p-4 h-100 d-flex flex-column align-items-center">
                        <div class="icon-box"><i class="fas fa-box-open fa-2x text-warning"></i></div>
                        <h4 class="fw-bold mb-3">Harga Grosir Spesial</h4>
                        
                        <!-- Box Highlight Harga Mitra -->
                        <div class="bg-white rounded-4 p-3 shadow text-dark w-100 mb-3 border border-warning" style="border-width: 3px !important;">
                            <p class="text-muted small mb-1 fw-bold">Harga Khusus Mitra</p>
                            <h3 class="fw-bold text-success mb-0">Rp 16.000</h3>
                            <span class="text-muted small d-block">/ box (Min. order 24 box)</span>
                        </div>
                        
                        <p class="opacity-75 small">Margin keuntungan maksimal jika dibandingkan dengan harga jual ritel di pasaran.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100">
                        <div class="icon-box"><i class="fas fa-truck-fast fa-2x text-warning"></i></div>
                        <h4 class="fw-bold mb-3">Sistem Terintegrasi</h4>
                        <p class="opacity-75">Pesan stok, gunakan voucher khusus mitra, kumpulkan poin CRM, dan lacak status pesanan dari dashboard secara real-time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100">
                        <div class="icon-box"><i class="fas fa-fire fa-2x text-warning"></i></div>
                        <h4 class="fw-bold mb-3">Jaminan Fresh</h4>
                        <p class="opacity-75">Produk didistribusikan langsung dari fasilitas dapur produksi kami, menjamin kualitas segar sampai ke tangan konsumen Anda.</p>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Aksi Kemitraan -->
            <div class="d-flex justify-content-center gap-4 flex-wrap mt-4 mb-5 pb-4">
                <div class="text-center" style="min-width: 250px;">
                    <a href="https://wa.me/6285781426832?text=Halo%20Admin%20Kade%20Pie%20Susu%20Lembang,%20saya%20tertarik%20untuk%20mendaftar%20menjadi%20Mitra%20Grosir.%20Boleh%20minta%20informasi%20persyaratannya?" target="_blank" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-bold text-dark shadow w-100">
                        <i class="fab fa-whatsapp text-success me-2"></i> Daftar Mitra Baru
                    </a>
                    <small class="d-block mt-2 text-white-50">*Hubungi admin untuk syarat & ketentuan</small>
                </div>
                <div class="text-center" style="min-width: 250px;">
                    <a href="{{ url('/pilih-akses') }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-bold shadow w-100" style="border-width: 2px;">
                        <i class="fas fa-sign-in-alt me-2"></i> Login & Pesan Stok
                    </a>
                    <small class="d-block mt-2 text-white-50">*Khusus mitra yang sudah terdaftar</small>
                </div>
            </div>

            <!-- Daftar Jaringan Mitra Loyal -->
            <div class="mt-5 pt-5 border-top border-light border-opacity-25 text-start">
                <h3 class="fw-bold mb-4 text-center">Jaringan Mitra Loyal Kami</h3>
                <p class="text-center opacity-75 mb-5">Produk Kade Pie Susu telah dipercaya dan tersebar di berbagai pusat oleh-oleh dan swalayan terkemuka.</p>
                
                <div class="row g-4 text-start small">
                    <!-- Kolom 1 -->
                    <div class="col-md-4">
                        <h5 class="text-warning fw-bold mb-3"><i class="fas fa-map-pin me-2"></i>Bandung Raya & Cimahi</h5>
                        <ul class="list-unstyled opacity-75" style="line-height: 1.8;">
                            <li><strong>Toko Pandan Wangi</strong> (Gegerkalong)</li>
                            <li><strong>Toko Laris Manis</strong> (Cijerah)</li>
                            <li><strong>Toko Sangkali</strong></li>
                            <li><strong>Al' Maksoem</strong></li>
                            <li><strong>Toko Bagus</strong> (Cimahi 1 & 2, Cimindi, M Toha, Gatsu, Cikutra, Cinunuk)</li>
                            <li><strong>ACR</strong> (Pusat Cimahi, Mekarwangi, Pajajaran, Cihanjuang)</li>
                            <li><strong>Pasmart LP Banceuy</strong> (Baleendah)</li>
                            <li><strong>Toko G & Z</strong> (Cipamokolan)</li>
                            <li><strong>Toko PGB</strong> (Merdeka)</li>
                            <li><strong>Toko Citra Rasa</strong> (Rest Area Tol Bojongsoang)</li>
                            <li><strong>Toko Cinta</strong> (Buah Batu)</li>
                            <li><strong>Toko Michele</strong> (Margacinta)</li>
                            <li><strong>RM Cibiuk</strong> (Batununggal)</li>
                            <li><strong>Nanakam Freshmart</strong> (Citarum)</li>
                            <li><strong>Rumah Mode</strong> (Pasteur)</li>
                        </ul>
                    </div>
                    
                    <!-- Kolom 2 -->
                    <div class="col-md-4">
                        <h5 class="text-warning fw-bold mb-3"><i class="fas fa-map-pin me-2"></i>Bandung Barat & Timur</h5>
                        <ul class="list-unstyled opacity-75" style="line-height: 1.8;">
                            <li><strong>Toko Kedai Zian</strong> (Cihampelas, KBB)</li>
                            <li><strong>Oleh2 Nusantara Snack</strong> (Cihampelas)</li>
                            <li><strong>Odjolali Snack</strong> (Cihampelas)</li>
                            <li><strong>Asia Afrika Snack</strong> (Lembang)</li>
                            <li><strong>Sariraos 5</strong> (Lembang)</li>
                            <li><strong>Toko Barokah</strong> (Cinunuk)</li>
                            <li><strong>Aisyah Cake</strong> (Jatinangor)</li>
                        </ul>
                    </div>

                    <!-- Kolom 3 -->
                    <div class="col-md-4">
                        <h5 class="text-warning fw-bold mb-3"><i class="fas fa-map-pin me-2"></i>Ciwidey & Jaringan Lainnya</h5>
                        <ul class="list-unstyled opacity-75" style="line-height: 1.8;">
                            <li><strong>Sarimanis 3</strong> (Ciwidey)</li>
                            <li><strong>Toko Manis Group</strong></li>
                            <li><strong>Toko Laris</strong></li>
                            <li><strong>Rahayu Snack</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feedback -->
    <section id="feedback" class="section-padding bg-white border-top">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-warning fw-bold text-uppercase">Testimoni</h6>
                <h2 class="fw-bold display-6">Apa Kata Pelanggan Kami?</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 h-100 bg-light rounded-4">
                        <div class="d-flex text-warning mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4 fst-italic">"Pie susunya krispi banget, nggak pelit vla! Awalnya mau beli di oren, tapi lihat di sini ada diskon dan bebas admin, jadi langsung order."</p>
                        <div class="d-flex align-items-center mt-auto">
                            <div class="bg-secondary rounded-circle me-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 45px; height: 45px;">D</div>
                            <div>
                                <h6 class="fw-bold mb-0">Dina M.</h6>
                                <small class="text-muted">Pelanggan Ritel</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 h-100 bg-light rounded-4">
                        <div class="d-flex text-warning mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4 fst-italic">"Sistem pemesanan buat mitranya gampang banget. Harga grosirnya transparan dan cuan banget buat dijual lagi di toko."</p>
                        <div class="d-flex align-items-center mt-auto">
                            <div class="bg-primary rounded-circle me-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 45px; height: 45px;">T</div>
                            <div>
                                <h6 class="fw-bold mb-0">Toko Oleh-Oleh AA</h6>
                                <small class="text-muted">Mitra Bisnis, Bandung</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main>
        @yield('konten')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container text-center">
            <img src="{{ asset('gambar/logo pie susu lembang.png') }}" alt="Logo" style="height: 60px; filter: grayscale(1) brightness(2);" class="mb-4 opacity-50">
            <h5 class="fw-bold mb-3">Kade Pie Susu Lembang</h5>
            <p class="text-muted mb-4">Menyajikan kualitas dan kelezatan asli dari Lembang untuk keluarga dan mitra bisnis Anda.</p>
            <hr class="border-secondary mb-4">
            <p class="mb-0 text-muted small">&copy; 2026 Kade Pie Susu Lembang | Designed by Aura Rachmawaty</p>
        </div>
    </footer>

    <!-- Floating WA -->
    <a href="https://wa.me/6285781426832" class="floating-wa d-flex align-items-center justify-content-center" target="_blank" title="Hubungi Kami via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>