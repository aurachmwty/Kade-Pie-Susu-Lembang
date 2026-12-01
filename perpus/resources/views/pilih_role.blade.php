<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akses - Kade Pie Susu Lembang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f39c12 0%, #d35400 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-choice {
            transition: all 0.3s ease;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }
        .card-choice:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2) !important;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #fff8e1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .btn-kade {
            background-color: #d35400;
            color: white;
            border-radius: 25px;
            font-weight: bold;
        }
        .btn-kade:hover {
            background-color: #a04000;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-5 text-white">
        <h1 class="fw-bold">Selamat Datang</h1>
        <p class="lead">Silakan pilih kategori akun Anda</p>
    </div>

    <div class="row justify-content-center g-4">
        <div class="col-md-5">
            <div class="card card-choice shadow-lg p-4 h-100">
                <div class="card-body text-center">
                    <div class="icon-box">
                        <i class="fas fa-shopping-bag fa-2x" style="color: #f39c12;"></i>
                    </div>
                    <h3 class="fw-bold">Retail</h3>
                    <p class="text-muted">Beli eceran untuk oleh-oleh atau konsumsi pribadi dengan harga reguler.</p>
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ url('/login') }}" class="btn btn-outline-dark rounded-pill">Login</a>
                        <a href="{{ url('/register') }}" class="btn btn-kade">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card card-choice shadow-lg p-4 h-100 border-top border-warning border-5">
                <div class="card-body text-center">
                    <div class="icon-box">
                        <i class="fas fa-handshake fa-2x" style="color: #d35400;"></i>
                    </div>
                    <h3 class="fw-bold">Mitra</h3>
                    <p class="text-muted">Akses harga grosir dan sistem manajemen stok khusus mitra resmi Kade.</p>
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ url('/login-mitra') }}" class="btn btn-dark rounded-pill py-2">
                            <i class="fas fa-lock me-2"></i> Login Khusus Mitra
                        </a>
                        <a href="https://wa.me/6285781426832" class="btn btn-link text-decoration-none mt-2" style="color: #d35400;">
                            Belum jadi mitra? <b>Hubungi Kami</b>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 text-white-50">
        <a href="{{ url('/') }}" class="text-white text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>