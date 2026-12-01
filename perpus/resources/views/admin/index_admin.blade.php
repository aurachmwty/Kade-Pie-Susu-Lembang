<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kade Pie Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Mengatur Variabel Warna Baru */
        :root { 
            --admin-bg: #f4f6f9; 
            --sidebar-width: 280px; 
            --kade-orange: #d35400; 
            --sidebar-bg: #1e1e2d; /* Warna Gelap Elegan */
            --sidebar-hover: #2b2b40; 
            --text-muted: #a2a3b7; 
            --text-light: #ffffff; 
        }
        
        body { background-color: var(--admin-bg); font-family: 'Inter', sans-serif; }
        
        /* Modifikasi Sidebar */
        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            background: var(--sidebar-bg); 
            overflow-y: auto; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1); 
            z-index: 99; 
        }
        
        .brand-logo { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .brand-logo h4 { color: var(--text-light) !important; } /* Teks Kade jadi putih */
        
        .nav-header { font-size: 0.75rem; text-transform: uppercase; color: #6c7293; padding: 20px 25px 10px; font-weight: 700; letter-spacing: 1px; }
        
        /* Modifikasi Menu Navigasi */
        .nav-link { 
            color: var(--text-muted); 
            padding: 12px 25px; 
            display: flex; 
            align-items: center; 
            transition: 0.3s; 
            font-weight: 500; 
            border-left: 3px solid transparent; 
        }
        
        .nav-link i { width: 25px; color: #6c7293; transition: 0.3s; }
        
        /* Efek Hover & Aktif (Aksen Oranye) */
        .nav-link:hover, .nav-link.active { 
            background-color: var(--sidebar-hover); 
            color: var(--kade-orange); 
            border-left: 3px solid var(--kade-orange); 
        }
        
        .nav-link:hover i, .nav-link.active i { color: var(--kade-orange); }
        
        /* Modifikasi Sub-Menu */
        .dropdown-toggle::after { margin-left: auto; transition: 0.3s; }
        .collapse-inner { background: #151521; padding-left: 15px; }
        
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
    </style>
</head>
<body>

@php
    // Langsung ambil dari session 'role_admin'
    $roleAdmin = Session::get('role_admin'); 
@endphp

<div class="sidebar">
    <div class="brand-logo text-center">
        <h4 class="fw-bold text-dark">Kade<span class="text-orange" style="color:#d35400">Admin</span></h4>
    </div>

    <nav class="nav flex-column">
        <div class="nav-header">General</div>
        <a class="nav-link {{ Request::is('index-admin') ? 'active' : '' }}" href="{{ url('/index-admin') }}" href="#"><i class="fas fa-home"></i> Dashboard</a>
        
        {{-- ======================================================= --}}
        {{-- BLOK MENU KHUSUS MANAJER (DISEMBUNYIKAN DARI OWNER) --}}
        @if($roleAdmin === 'manajer')
        
        <a class="nav-link {{ Request::is('manajemen-user') ? 'active' : '' }}" href="{{ url('/manajemen-user') }}" href="#"><i class="fas fa-users-cog"></i> Manajemen User</a>

        <div class="nav-header">Data Retail</div>
        <a class="nav-link dropdown-toggle {{ Request::is('info-diskon', 'voucher-admin', 'produk-admin', 'pesanan-admin', 'transaksi-admin', 'feedback-admin') ? 'active' : '' }}" 
        href="#menuPelanggan" 
        data-bs-toggle="collapse"
        aria-expanded="{{ Request::is('info-diskon', 'voucher-admin', 'produk-admin', 'pesanan-admin', 'transaksi-admin', 'feedback-admin') ? 'true' : 'false' }}">
            <i class="fas fa-user"></i> Retail
        </a>
        <div class="collapse collapse-inner {{ Request::is('info-diskon', 'voucher-admin', 'produk-admin', 'pesanan-admin', 'transaksi-admin', 'feedback-admin') ? 'show' : '' }}" id="menuPelanggan">
            <a class="nav-link small {{ Request::is('pesanan-admin') ? 'active' : '' }}" href="{{ url('/pesanan-admin') }}" href="#"><i class="fas fa-shopping-cart"></i> Pesanan</a>
            <a class="nav-link small {{ Request::is('info-diskon') ? 'active' : '' }}" href="{{ url('/info-diskon') }}" href="#"><i class="fas fa-info-circle"></i> Info Diskon</a>
            <a class="nav-link small {{ Request::is('voucher-admin') ? 'active' : '' }}" href="{{ url('/voucher-admin') }}" href="#"><i class="fas fa-ticket-alt"></i> Voucher</a>
            <a class="nav-link small {{ Request::is('produk-admin') ? 'active' : '' }}" href="{{ url('/produk-admin') }}" href="#"><i class="fas fa-box"></i> Produk</a>
            <a class="nav-link small {{ Request::is('feedback-admin') ? 'active' : '' }}" href="{{ url('/feedback-admin') }}" href="#"><i class="fas fa-comment-alt"></i> Feedback</a>

        </div>

        <div class="nav-header">Data Mitra</div>
        <a class="nav-link dropdown-toggle {{ Request::is('stok-mitra-admin*', 'info-diskon-mitra-admin*', 'voucher-mitra-admin*', 'produk-mitra-admin*', 'pesanan-mitra-admin*', 'transaksi-mitra-admin*', 'feedback-mitra-admin*') ? 'active' : '' }}" 
        href="#menuMitra" 
        data-bs-toggle="collapse" 
        aria-expanded="{{ Request::is('stok-mitra-admin*', 'info-diskon-mitra-admin*', 'voucher-mitra-admin*', 'produk-mitra-admin*', 'pesanan-mitra-admin*', 'transaksi-mitra-admin*', 'feedback-mitra-admin*') ? 'true' : 'false' }}">
            <i class="fas fa-store"></i> Mitra Bisnis
        </a>
        <div class="collapse collapse-inner {{ Request::is('stok-mitra-admin*', 'info-diskon-mitra-admin*', 'voucher-mitra-admin*', 'produk-mitra-admin*', 'pesanan-mitra-admin*', 'transaksi-mitra-admin*', 'feedback-mitra-admin*') ? 'show' : '' }}" id="menuMitra">
            <a class="nav-link small {{ Request::is('pesanan-mitra-admin') ? 'active' : '' }}" href="{{ url('/pesanan-mitra-admin') }}" href="#"><i class="fas fa-shipping-fast"></i> Pesanan</a>
            <a class="nav-link small {{ Request::is('stok-mitra-admin') ? 'active' : '' }}" href="{{ url('/stok-mitra-admin') }}" href="#"><i class="fas fa-warehouse"></i> Stok Mitra</a> 
            <a class="nav-link small {{ Request::is('info-diskon-mitra-admin') ? 'active' : '' }}" href="{{ url('/info-diskon-mitra-admin') }}" href="#"><i class="fas fa-info-circle"></i> Info Diskon</a>
            <a class="nav-link small {{ Request::is('voucher-mitra-admin') ? 'active' : '' }}" href="{{ url('/voucher-mitra-admin') }}" href="#"><i class="fas fa-ticket-alt"></i> Voucher</a>
            <a class="nav-link small {{ Request::is('produk-mitra-admin') ? 'active' : '' }}" href="{{ url('/produk-mitra-admin') }}" href="#"><i class="fas fa-box"></i> Produk</a>
            <a class="nav-link small {{ Request::is('feedback-mitra-admin') ? 'active' : '' }}" href="{{ url('/feedback-mitra-admin') }}" href="#"><i class="fas fa-comment-alt"></i> Feedback Mitra</a>
        </div>

        @endif 
        {{-- AKHIR BLOK MENU KHUSUS MANAJER --}}
        {{-- ======================================================= --}}

        <hr class="mx-3 mt-4">
        <a class="nav-link text-danger" href="{{ url('/logout-admin') }}"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    @yield('konten_admin')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>