<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Retail - Kade Pie Susu Lembangs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #fff8e1; min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
        .card-login { border: none; border-radius: 25px; box-shadow: 0 10px 25px rgba(211, 84, 0, 0.1); }
        .btn-pelanggan { background: #f39c12; color: white; border-radius: 12px; font-weight: bold; border: none; transition: 0.3s; }
        .btn-pelanggan:hover { background: #d35400; color: white; transform: scale(1.02); }
        .text-orange { color: #d35400; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-login p-4">
                    <div class="text-center mb-4">
                        <div class="bg-warning d-inline-block p-3 rounded-circle mb-3">
                            <i class="fas fa-shopping-basket fa-2x text-white"></i>
                        </div>
                        <h3 class="fw-bold">Login Retail</h3>
                        <p class="text-muted small">Login untuk mulai belanja Pie Susu</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger border-0 small text-center mb-3" style="border-radius: 10px;">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if(session('sukses'))
                        <div class="alert alert-success border-0 small text-center mb-3" style="border-radius: 10px;">
                            <i class="fas fa-check-circle me-1"></i> {{ session('sukses') }}
                        </div>
                    @endif

                    <form action="{{ url('/proses-login-pelanggan') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="small fw-bold text-secondary">EMAIL</label>
                            <input type="email" name="email" class="form-control form-control-lg fs-6" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-secondary">PASSWORD</label>
                            <input type="password" name="password" class="form-control form-control-lg fs-6" placeholder="******" required>
                        </div>
                        <button type="submit" class="btn btn-pelanggan w-100 py-3 shadow-sm">LOGIN</button>
                        
                        <div class="text-center mt-4 small">
                            Belum punya akun? <a href="{{ url('/register') }}" class="text-orange fw-bold text-decoration-none">Register Akun</a>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-4">
                    <a href="{{ url('/pilih-akses') }}" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>