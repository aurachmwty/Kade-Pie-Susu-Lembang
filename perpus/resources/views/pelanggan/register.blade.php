<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Kade Pie Susu Lembang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: #fdf2e9; 
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(211, 84, 0, 0.1);
        }
        .header-register {
            background-color: #d35400;
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 30px;
            text-align: center;
        }
        .btn-kade {
            background-color: #d35400;
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
            border: none;
        }
        .btn-kade:hover {
            background-color: #f39c12;
            color: white;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            background-color: #f8f9fa;
            border: 1px solid #eee;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #f39c12;
            box-shadow: 0 0 0 0.25rem rgba(243, 156, 18, 0.1);
        }
        .text-orange { color: #d35400; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card register-card">
                <div class="header-register">
                    <i class="fas fa-user-plus fa-3x mb-3"></i>
                    <h3 class="fw-bold mb-0">Buat Akun Baru</h3>
                    <small class="opacity-75">Gabung menjadi bagian dari pecinta Pie Susu Lembang</small>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ url('/simpan-register') }}" method="POST">
                        @csrf 
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">NAMA LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Aura Rachmawaty" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ALAMAT EMAIL</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="aura@email.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">NOMOR WHATSAPP</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fab fa-whatsapp text-muted"></i></span>
                                <input type="tel" name="whatsapp" class="form-control" placeholder="0812xxxxxxx" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ALAMAT TUJUAN</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Lembang No. 12, Bandung" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-secondary">KATA SANDI</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="******" required>
                                <button class="btn btn-outline-secondary border-0 bg-grey" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="eyeIcon1"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-5">
                            <label class="small fw-bold text-secondary">KONFIRMASI KATA SANDI</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light"><i class="fas fa-check-double text-muted"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="******" required>
                                <button class="btn btn-outline-secondary border-0 bg-grey" type="button" id="togglePasswordConfirmation">
                                    <i class="fas fa-eye" id="eyeIcon2"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-kade shadow">DAFTAR</button>
                        </div>

                        <p class="text-center small text-muted">
                            Sudah punya akun? <a href="{{ url('/login') }}" class="text-orange fw-bold text-decoration-none">Masuk di sini</a>
                        </p>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ url('/pilih-akses') }}" class="text-muted text-decoration-none small">
                    <i class="fas fa-chevron-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Logika untuk Lihat Password (Atas)
    const btnAtas = document.querySelector('#togglePassword');
    const inputAtas = document.querySelector('#password');
    const iconAtas = document.querySelector('#eyeIcon1');

    btnAtas.addEventListener('click', function() {
        const type = inputAtas.type === "password" ? "text" : "password";
        inputAtas.type = type;
        iconAtas.classList.toggle('fa-eye');
        iconAtas.classList.toggle('fa-eye-slash');
    });

    // 2. Logika untuk Lihat Password (Konfirmasi)
    const btnBawah = document.querySelector('#togglePasswordConfirmation');
    const inputBawah = document.querySelector('#password_confirmation');
    const iconBawah = document.querySelector('#eyeIcon2');

    btnBawah.addEventListener('click', function() {
        const type = inputBawah.type === "password" ? "text" : "password";
        inputBawah.type = type;
        iconBawah.classList.toggle('fa-eye');
        iconBawah.classList.toggle('fa-eye-slash');
    });

    // 3. LOGIKA WARNING (KATA SANDI TIDAK SAMA)
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        const pass = inputAtas.value;
        const confirmPass = inputBawah.value;

        if (pass !== confirmPass) {
            e.preventDefault(); 
            alert("Kata sandi dan konfirmasi tidak cocok");
            inputBawah.style.borderColor = "red";
            inputBawah.focus();
        }
    });
</script>

</body>
</html>