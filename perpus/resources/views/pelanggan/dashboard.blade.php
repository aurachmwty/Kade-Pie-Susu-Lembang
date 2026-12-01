<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kade Pie Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
                    width: 260px;
                    height: 100vh;
                    position: fixed;
                    background: linear-gradient(
                        180deg,
                        #fff8f0 0%,
                        #ffe8d6 50%,
                        #ffd8b5 100%
                    );
                    border-right: 1px solid #f3c9a5;
                    padding-top: 20px;
                    z-index: 1000;
                    box-shadow: 2px 0 15px rgba(0,0,0,0.05);
                }
        .nav-link {
                    color: #5c4033;
                    padding: 12px 25px;
                    margin: 4px 15px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    transition: all 0.3s ease;
                    text-decoration: none;
                }

        .nav-link i {
                    width: 25px;
                }

        .nav-link:hover {
                    background: rgba(255,255,255,0.7);
                    color: #d35400;
                    transform: translateX(5px);
                }

        .nav-link.active {
                    background: #d35400;
                    color: white;
                    font-weight: 600;
                    box-shadow: 0 4px 10px rgba(211,84,0,0.25);
                }
        .main-content { margin-left: 260px; padding: 30px; }
        .text-orange { color: #d35400; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="px-4 mb-4">
        <h4 class="fw-bold text-orange">Kade<span class="text-dark">PieSusu</span></h4>
        <small class="badge bg-orange-subtle text-orange">
            {{ Session::has('login') ? 'Akses Mitra' : 'Akses Retail' }}
        </small>
    </div>
    
    <nav class="nav flex-column">
        <a class="nav-link {{ Request::is('dashboard-pelanggan') ? 'active' : '' }}" href="{{ url('/dashboard-pelanggan') }}"><i class="fas fa-shopping-cart"></i> Pesanan</a>
        <a class="nav-link {{ Request::is('riwayat-pesanan') ? 'active' : '' }}" href="{{ url('/riwayat-pesanan') }}"><i class="fas fa-history"></i> Riwayat Pesanan</a>
        <a class="nav-link {{ Request::is('informasi-diskon') ? 'active' : '' }}" href="{{ url('/informasi-diskon') }}"><i class="fas fa-percentage"></i> Informasi Diskon</a>
        <a class="nav-link {{ Request::is('daftar-produk') ? 'active' : '' }}" href="{{ url('/daftar-produk') }}"><i class="fas fa-box-open"></i> Produk</a>
        <a class="nav-link {{ Request::is('profile-pelanggan') ? 'active' : '' }}" href="{{ url('/profile-pelanggan') }}"><i class="fas fa-user-cog"></i> Profile</a>
        <hr class="mx-3">
        <a class="nav-link text-danger" href="{{ url('/logout') }}"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
        <h5 class="fw-bold mb-0">Selamat Datang, 
            <span class="text-orange">{{ Session::get('nama_pelanggan') ?? Session::get('toko') }}</span>!
        </h5>
        <img src="https://ui-avatars.com/api/?name={{ Session::get('nama_pelanggan') ?? Session::get('toko') }}&background=d35400&color=fff" class="rounded-circle" width="35">
    </div>

    @yield('konten_dashboard')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>