<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mitra - Kade Pie Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #2c3e50; min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
        .card-mitra { border: none; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); overflow: hidden; }
        .header-mitra { background: #d35400; color: white; padding: 30px; text-align: center; }
        .btn-mitra { background: #d35400; color: white; font-weight: bold; border-radius: 8px; border: none; transition: 0.3s; }
        .btn-mitra:hover { background: #a04000; color: white; }
        .form-label { color: #555; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-mitra">
                    <div class="header-mitra">
                        <i class="fas fa-handshake fa-3x mb-3"></i>
                        <h4 class="fw-bold mb-0">Login Mitra</h4>
                        <small class="opacity-75">Login untuk mulai belanja Pie Susu</small>
                    </div>
                    <div class="card-body p-4 p-md-5 bg-white">

                        @if(session('error'))
                            <div class="alert alert-danger border-0 small text-center mb-3">
                                <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ url('/proses-login-mitra') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">ID MITRA</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="text" name="mitra_id" class="form-control bg-light border-0" placeholder="Masukkan ID Mitra" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-key text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-0" placeholder="******" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-mitra w-100 py-3 shadow">LOGIN</button>
                            <div class="text-center mt-4">
                                <a href="https://wa.me/6285781426832" class="text-decoration-none small" style="color: #d35400;">Bantuan Login? <b>Hubungi Admin</b></a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4 text-white-50">
                    <a href="{{ url('/pilih-akses') }}" class="text-white-50 text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>