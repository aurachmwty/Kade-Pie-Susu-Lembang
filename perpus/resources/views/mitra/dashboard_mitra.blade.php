<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra Dashboard - Kade Pie Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --kade-dark: #2c3e50; --kade-orange: #d35400; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { width: 280px; height: 100vh; position: fixed; background: var(--kade-dark); color: white; padding-top: 20px; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 25px; margin: 4px 15px; border-radius: 8px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--kade-orange); color: white; }
        .main-content { margin-left: 280px; padding: 40px; }
        .card-mitra { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="px-4 mb-4">
        <h4 class="fw-bold text-white">Kade<span style="color: var(--kade-orange)">Mitra</span></h4>
        <small class="text-white-50">Kade Pie Susu Lembang</small>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link {{ Request::is('dashboard-mitra') ? 'active' : '' }}" href="{{ url('/dashboard-mitra') }}"><i class="fas fa-shopping-basket me-2"></i> Pesanan</a>
        <a class="nav-link {{ Request::is('riwayat-mitra') ? 'active' : '' }}" href="{{ url('/riwayat-mitra') }}"><i class="fas fa-history me-2"></i> Riwayat Pesanan</a>
        <a class="nav-link {{ Request::is('laporan-stok') ? 'active' : '' }}" href="{{ url('/laporan-stok') }}"><i class="fas fa-box me-2"></i> Lapor Sisa Stok</a>
        <a class="nav-link {{ Request::is('diskon-mitra') ? 'active' : '' }}" href="{{ url('/diskon-mitra') }}"><i class="fas fa-percentage me-2"></i> Informasi Diskon</a>
        <a class="nav-link {{ Request::is('katalog-mitra') ? 'active' : '' }}" href="{{ url('/katalog-mitra') }}"><i class="fas fa-tags me-2"></i> Produk</a>
        <a class="nav-link {{ Request::is('profile-mitra') ? 'active' : '' }}" href="{{ url('/profile-mitra') }}"><i class="fas fa-user-tie me-2"></i> Profile</a>
        <hr class="mx-3 opacity-25">
        <a class="nav-link text-danger" href="{{ url('/logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    @yield('konten_mitra')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>