@extends('pelanggan.dashboard')

@section('konten_dashboard')
<div class="container-fluid px-2">

    {{-- ALERT PESAN --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius:12px; border:none;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius:12px; border:none;">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('success_password'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius:12px; border:none;">
            <i class="fas fa-lock me-2"></i> {{ session('success_password') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error_password'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius:12px; border:none;">
            <i class="fas fa-lock me-2"></i> {{ session('error_password') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- KOLOM KIRI: Kartu Member --}}
        <div class="col-md-5">

            {{-- Kartu Member --}}
            <div class="card border-0 shadow text-white overflow-hidden mb-4"
                 style="border-radius:20px; background: {{ $member['warna'] }};">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="small mb-0 opacity-75">Membership Level</p>
                            <h3 class="fw-bold mb-0">{{ $member['level'] }} MEMBER</h3>
                        </div>
                        @if($member['level'] == 'PLATINUM')
                            <i class="fas fa-gem fa-2x opacity-50"></i>
                        @elseif($member['level'] == 'GOLD')
                            <i class="fas fa-crown fa-2x opacity-50"></i>
                        @else
                            <i class="fas fa-star fa-2x opacity-50"></i>
                        @endif
                    </div>

                    <div class="mb-3">
                        <p class="small mb-0 opacity-75">Total Kade Poin</p>
                        <h1 class="fw-bold mb-0">{{ number_format($profil->poin) }} <span class="fs-6 fw-normal">Poin</span></h1>
                        <small class="opacity-75">dari Rp {{ number_format($total_belanja) }} total belanja selesai</small>
                    </div>

                    {{-- Progress ke level berikutnya --}}
                    @if($member['next'])
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="opacity-75">Menuju {{ $member['label_next'] }}</span>
                                <span class="fw-bold">{{ $progress }}%</span>
                            </div>
                            <div class="progress" style="height:6px; border-radius:10px; background:rgba(255,255,255,0.3);">
                                <div class="progress-bar bg-white" style="width:{{ $progress }}%; border-radius:10px;"></div>
                            </div>
                            <small class="opacity-75">{{ number_format($member['next'] - $profil->poin) }} poin lagi ke {{ $member['label_next'] }}</small>
                        </div>
                    @else
                        <div class="mb-3">
                            <span class="badge bg-white text-dark fw-bold px-3 py-2">
                                <i class="fas fa-trophy me-1 text-warning"></i> Level Tertinggi
                            </span>
                        </div>
                    @endif

                    <div>
                        <p class="small mb-0 opacity-75">Nama Member</p>
                        <p class="fw-bold mb-0 text-uppercase">{{ $profil->nama }}</p>
                    </div>
                </div>
            </div>

            {{-- Benefit Member --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:15px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-gift me-2" style="color:#d35400;"></i>
                        Benefit {{ $member['level'] }} Member
                    </h6>
                    @foreach($member['benefit'] as $b)
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle me-2 text-success small"></i>
                            <span class="small">{{ $b }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Riwayat Poin (5 Transaksi Terakhir) --}}
            <div class="card border-0 shadow-sm" style="border-radius:15px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-history me-2" style="color:#d35400;"></i>
                        Riwayat Poin
                    </h6>
                    @forelse($riwayat as $r)
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                            <div>
                                <p class="mb-0 small fw-bold">{{ $r->no_order }}</p>
                                <p class="mb-0 text-muted" style="font-size:0.75rem;">
                                    {{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}
                                    &bull; {{ $r->status }}
                                </p>
                            </div>
                            @if($r->status == 'Selesai')
                                <span class="badge bg-success px-2">+{{ number_format($r->total / 1000) }} poin</span>
                            @else
                                <span class="badge bg-light text-muted px-2">Pending</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small text-center mb-0">Belum ada riwayat pesanan.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: Form Edit Profil --}}
        <div class="col-md-7">

            {{-- Form Update Profil --}}
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius:15px;">
                <h5 class="fw-bold mb-4">
                    <i class="fas fa-user-edit me-2" style="color:#d35400;"></i>
                    Informasi Akun
                </h5>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted">NAMA LENGKAP</label>
                            <input type="text" name="nama" class="form-control bg-light border-0 py-2 @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $profil->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted">NOMOR WHATSAPP</label>
                            <input type="text" name="whatsapp" class="form-control bg-light border-0 py-2 @error('whatsapp') is-invalid @enderror"
                                   value="{{ old('whatsapp', $profil->whatsapp) }}" required>
                            @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted">ALAMAT LENGKAP</label>
                            <textarea name="alamat" rows="3" class="form-control bg-light border-0 py-2 @error('alamat') is-invalid @enderror"
                                      placeholder="Masukkan alamat lengkap...">{{ old('alamat', $profil->alamat) }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted">EMAIL</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-2 @error('email') is-invalid @enderror"
                                value="{{ old('email', $profil->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 mt-2 text-end">
                            <button type="submit" class="btn btn-warning text-white fw-bold px-4 shadow-sm" style="border-radius:10px;">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Form Ganti Password --}}
            <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-lock me-2" style="color:#d35400;"></i>
                    Ganti Password
                </h5>
                <p class="text-muted mb-4 small">Pastikan password baru minimal 6 karakter.</p>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-1">PASSWORD LAMA</label>
                            <div class="input-group">
                                <input type="password" name="password_lama" id="password_lama" class="form-control bg-light border-0 py-2" placeholder="Masukkan password lama" required>
                                <button class="btn btn-light bg-light border-0 text-secondary" type="button" onclick="togglePassword('password_lama', 'eye_lama')">
                                    <i class="fas fa-eye-slash" id="eye_lama"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-1">PASSWORD BARU</label>
                            <div class="input-group">
                                <input type="password" name="password_baru" id="password_baru" class="form-control bg-light border-0 py-2" placeholder="Minimal 6 karakter" required oninput="checkStrength()">
                                <button class="btn btn-light bg-light border-0 text-secondary" type="button" onclick="togglePassword('password_baru', 'eye_baru')">
                                    <i class="fas fa-eye-slash" id="eye_baru"></i>
                                </button>
                            </div>
                            <div class="progress mt-2" style="height: 5px; display: none;" id="strength_bar_container">
                                <div id="strength_bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small id="strength_text" class="text-muted" style="font-size: 0.75rem; display: none;"></small>
                        </div>

                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-1">KONFIRMASI PASSWORD BARU</label>
                            <div class="input-group">
                                <input type="password" name="password_baru_confirmation" id="password_konfirmasi" class="form-control bg-light border-0 py-2" placeholder="Ulangi password baru" required oninput="checkMatch()">
                                <button class="btn btn-light bg-light border-0 text-secondary" type="button" onclick="togglePassword('password_konfirmasi', 'eye_konfirmasi')">
                                    <i class="fas fa-eye-slash" id="eye_konfirmasi"></i>
                                </button>
                            </div>
                            <small id="match_text" class="text-danger" style="font-size: 0.75rem; display: none;">Password tidak cocok!</small>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" class="btn btn-warning fw-bold px-4 shadow-sm text-white" style="border-radius:10px; background-color: #ffb703; border-color: #ffb703;">
                                <i class="fas fa-key me-2"></i> Ubah Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Fungsi untuk Toggle Mata (Lihat Password)
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }

    // 2. Fungsi Cek Kekuatan Password
    function checkStrength() {
        const password = document.getElementById('password_baru').value;
        const barContainer = document.getElementById('strength_bar_container');
        const bar = document.getElementById('strength_bar');
        const text = document.getElementById('strength_text');

        if (password.length > 0) {
            barContainer.style.display = 'flex';
            text.style.display = 'block';
        } else {
            barContainer.style.display = 'none';
            text.style.display = 'none';
            return;
        }

        let strength = 0;
        if (password.length >= 6) strength += 25;
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]+/)) strength += 10;
        if (password.match(/[A-Z]+/)) strength += 20;
        if (password.match(/[0-9]+/)) strength += 20;

        bar.style.width = strength + '%';

        if (strength < 50) {
            bar.className = 'progress-bar bg-danger';
            text.innerHTML = 'Lemah (Gunakan kombinasi huruf besar & angka)';
            text.className = 'text-danger';
        } else if (strength >= 50 && strength < 80) {
            bar.className = 'progress-bar bg-warning';
            text.innerHTML = 'Sedang';
            text.className = 'text-warning';
        } else {
            bar.className = 'progress-bar bg-success';
            text.innerHTML = 'Kuat';
            text.className = 'text-success';
        }
    }

    // 3. Fungsi Cek Konfirmasi Password
    function checkMatch() {
        const pass = document.getElementById('password_baru').value;
        const confirmPass = document.getElementById('password_konfirmasi').value;
        const matchText = document.getElementById('match_text');

        if(confirmPass.length > 0) {
            matchText.style.display = 'block';
            if(pass === confirmPass) {
                matchText.innerHTML = 'Password cocok <i class="fas fa-check"></i>';
                matchText.className = 'text-success';
            } else {
                matchText.innerHTML = 'Password tidak cocok!';
                matchText.className = 'text-danger';
            }
        } else {
            matchText.style.display = 'none';
        }
    }
</script>

<style>
    .input-group .form-control:focus {
        box-shadow: none;
        border-color: #ced4da;
    }
    .input-group .btn-light {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
</style>
@endsection