<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kade Pie Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .login-card { width: 400px; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .login-header { background: #2c3e50; color: white; padding: 30px; text-align: center; }
        .btn-admin { background: #d35400; color: white; border: none; font-weight: bold; transition: 0.3s; }
        .btn-admin:hover { background: #e67e22; transform: translateY(-2px); }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="login-header">
        <i class="fas fa-user-shield fa-3x mb-3"></i>
        <h4 class="fw-bold mb-0">Admin Panel</h4>
        <small class="opacity-75">Kade Pie Susu Lembang</small>
    </div>
    <div class="card-body p-4">
        @if(Session::has('error'))
            <div class="alert alert-danger small py-2 mb-3 border-0" style="border-radius: 10px;">
                <i class="fas fa-exclamation-circle me-1"></i> {{ Session::get('error') }}
            </div>
        @endif

        <form action="{{ url('/proses-login-admin') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">USERNAME</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control bg-light border-0" placeholder="Masukkan username admin" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-admin w-100 py-3 shadow-sm">
                LOGIN <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
    <div class="card-footer bg-white border-0 text-center pb-4">
        <a href="{{ url('/pilih-akses') }}" class="text-decoration-none small text-muted">
            <i class="fas fa-chevron-left me-1"></i> Kembali ke Halaman Utama
        </a>
    </div>
</div>

</body>
</html>