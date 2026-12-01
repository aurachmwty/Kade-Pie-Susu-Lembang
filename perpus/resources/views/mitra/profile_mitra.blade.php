@extends('mitra.dashboard_mitra')

@section('konten_mitra')

{{-- Alert --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error_password'))
<div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error_password') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container-fluid px-3 py-3">
    <div class="row g-4">

        {{-- ── Kolom Kiri ── --}}
        <div class="col-lg-5">

            {{-- Member Card --}}
            <div class="member-card text-white mb-4" style="background: {{ $member['warna'] }};">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="small mb-0 opacity-75 text-uppercase" style="letter-spacing:.6px;">Membership Level</p>
                        <h2 class="fw-black mb-0" style="letter-spacing:1px;">{{ $member['level'] }} MEMBER</h2>
                    </div>
                    <div>
                        @if($member['level'] === 'PLATINUM')
                            <i class="fas fa-gem fa-2x opacity-75"></i>
                        @elseif($member['level'] === 'GOLD')
                            <i class="fas fa-crown fa-2x opacity-75"></i>
                        @else
                            <i class="fas fa-star fa-2x opacity-75"></i>
                        @endif
                    </div>
                </div>

                {{-- Poin --}}
                <div class="mb-1">
                    <p class="small mb-0 opacity-75">Total Kade Poin</p>
                    <h1 class="fw-black mb-0">
                        {{ number_format($mitra->poin, 0, ',', '.') }}
                        <span class="fs-6 fw-normal">Poin</span>
                    </h1>
                </div>

                {{-- Info cara hitung --}}
                <div class="poin-info-chip mb-3">
                    <i class="fas fa-box me-1"></i>
                    {{ number_format($total_box_selesai, 0, ',', '.') }} box selesai
                    &nbsp;·&nbsp;
                    <i class="fas fa-calculator me-1"></i>
                    24 box = 50 poin
                </div>

                {{-- Progress --}}
                @if($member['next'])
                <div class="mb-3">
                    <div class="d-flex justify-content-between small opacity-75 mb-1">
                        <span>Menuju {{ $member['label_next'] }}</span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="progress" style="height:6px;background:rgba(255,255,255,.3);border-radius:10px;">
                        <div class="progress-bar bg-white" style="width:{{ $progress }}%;border-radius:10px;"></div>
                    </div>
                    <p class="small opacity-75 mt-1 mb-0">
                        {{ number_format($member['next'] - $mitra->poin, 0, ',', '.') }} poin lagi ke {{ $member['label_next'] }}
                    </p>
                </div>
                @else
                <div class="mb-3">
                    <span class="badge bg-white text-dark fw-bold px-3 py-2">
                        <i class="fas fa-trophy me-1 text-warning"></i> Level Tertinggi
                    </span>
                </div>
                @endif

                {{-- Nama --}}
                <div>
                    <p class="small mb-0 opacity-75">Nama Member</p>
                    <p class="fw-bold mb-0 text-uppercase" style="letter-spacing:.5px;">{{ $mitra->nama_pemilik }}</p>
                    <p class="small mb-0 opacity-75">{{ $mitra->nama_toko }}</p>
                </div>
            </div>

            {{-- Benefit --}}
            <div class="info-card mb-4">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-gift me-2" style="color:#e67e22;"></i>
                    Benefit {{ $member['level'] }} Member
                </h6>
                @foreach($member['benefit'] as $b)
                <div class="d-flex align-items-center gap-2 mb-2 small">
                    <i class="fas fa-check-circle text-success flex-shrink-0"></i>
                    <span>{{ $b }}</span>
                </div>
                @endforeach

                {{-- Info threshold --}}
                <div class="mt-3 pt-3 border-top small text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>Silver</strong> 0–1.999 poin &nbsp;·&nbsp;
                    <strong>Gold</strong> 2.000–4.999 poin &nbsp;·&nbsp;
                    <strong>Platinum</strong> 5.000+ poin
                </div>
            </div>

            {{-- Riwayat Pesanan --}}
            <div class="info-card">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-history me-2" style="color:#e67e22;"></i>
                    Riwayat Pesanan
                </h6>
                @forelse($riwayat as $r)
                <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2 small">
                    <div>
                        <p class="fw-bold mb-0">{{ $r->no_order }}</p>
                        <p class="text-muted mb-0">
                            {{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}
                            &bull; {{ $r->total_box }} box
                        </p>
                        <p class="text-muted mb-0">{{ $r->status }}</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 text-nowrap
                        @if($r->status === 'Selesai') bg-success-light text-success
                        @elseif(str_contains($r->status ?? '', 'Menunggu')) bg-warning-light text-warning
                        @elseif($r->status === 'Siap Kirim') bg-info-light text-info
                        @else bg-secondary-light text-secondary @endif">
                        @if($r->status === 'Selesai')
                            +{{ number_format($r->poin_didapat, 0, ',', '.') }} poin
                        @else
                            Pending
                        @endif
                    </span>
                </div>
                @empty
                <p class="text-muted small text-center py-2">
                    <i class="fas fa-inbox me-1"></i> Belum ada riwayat pesanan.
                </p>
                @endforelse
            </div>

        </div>

        {{-- ── Kolom Kanan ── --}}
        <div class="col-lg-7">

            {{-- Informasi Akun (READ-ONLY) --}}
            <div class="info-card mb-4">
                <h5 class="fw-bold mb-1">
                    <i class="fas fa-user-circle me-2" style="color:#e67e22;"></i>
                    Informasi Akun
                </h5>
                <p class="text-muted small mb-4">Data akun dikelola oleh admin. Hubungi admin untuk perubahan.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="field-label">NAMA PEMILIK</label>
                        <div class="field-readonly">{{ $mitra->nama_pemilik }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">NAMA TOKO</label>
                        <div class="field-readonly">{{ $mitra->nama_toko }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">NOMOR WHATSAPP</label>
                        <div class="field-readonly">{{ $mitra->whatsapp }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">ID MITRA</label>
                        <div class="field-readonly">
                            <code style="color:#e67e22;">{{ $mitra->mitra_id }}</code>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="field-label">ALAMAT TOKO</label>
                        <div class="field-readonly" style="min-height:56px;">{{ $mitra->alamat ?? '-' }}</div>
                    </div>
                </div>

                <div class="alert alert-info d-flex align-items-center gap-2 mt-3 mb-0 small" style="border-radius:10px;">
                    <i class="fas fa-info-circle flex-shrink-0"></i>
                    <span>Untuk mengubah data akun, hubungi admin melalui WhatsApp atau kunjungi kantor Kade Pie Susu.</span>
                </div>
            </div>

            {{-- Ganti Password --}}
            <div class="info-card">
                <h5 class="fw-bold mb-1">
                    <i class="fas fa-lock me-2" style="color:#e67e22;"></i>
                    Ganti Password
                </h5>
                <p class="text-muted small mb-4">Pastikan password baru minimal 6 karakter.</p>

                <form action="{{ route('mitra.ganti.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="field-label">PASSWORD LAMA</label>
                            <div class="input-group">
                                <input type="password" name="password_lama" id="pw_lama"
                                    class="form-control bg-light border-0 py-2"
                                    placeholder="Masukkan password lama" required>
                                <button class="btn btn-light border-0" type="button" onclick="togglePw('pw_lama',this)">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">PASSWORD BARU</label>
                            <div class="input-group">
                                <input type="password" name="password_baru" id="pw_baru"
                                    class="form-control bg-light border-0 py-2"
                                    placeholder="Minimal 6 karakter" required>
                                <button class="btn btn-light border-0" type="button" onclick="togglePw('pw_baru',this)">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">KONFIRMASI PASSWORD BARU</label>
                            <div class="input-group">
                                <input type="password" name="password_baru_confirmation" id="pw_konfirm"
                                    class="form-control bg-light border-0 py-2"
                                    placeholder="Ulangi password baru" required>
                                <button class="btn btn-light border-0" type="button" onclick="togglePw('pw_konfirm',this)">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Strength indicator --}}
                        <div class="col-12">
                            <div class="d-flex gap-1 mb-1" id="strength-bars">
                                <div class="strength-bar" id="sb1"></div>
                                <div class="strength-bar" id="sb2"></div>
                                <div class="strength-bar" id="sb3"></div>
                                <div class="strength-bar" id="sb4"></div>
                            </div>
                            <small class="text-muted" id="strength-text"></small>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning text-white fw-bold px-4 shadow-sm">
                                <i class="fas fa-key me-2"></i>Ubah Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

document.getElementById('pw_baru').addEventListener('input', function () {
    const val = this.value;
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
    if (/[0-9]/.test(val) || /[^a-zA-Z0-9]/.test(val)) score++;

    const colors = ['#e74c3c', '#e67e22', '#f1c40f', '#27ae60'];
    const labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];

    for (let i = 1; i <= 4; i++) {
        document.getElementById('sb' + i).style.background =
            i <= score ? colors[score - 1] : '#e9ecef';
    }
    document.getElementById('strength-text').textContent =
        val.length > 0 ? (labels[score - 1] ?? '') : '';
});
</script>

<style>
.member-card {
    border-radius: 20px;
    padding: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,.15);
}
.member-card::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}

.poin-info-chip {
    display: inline-block;
    background: rgba(255,255,255,.2);
    border-radius: 20px;
    padding: 4px 12px;
    font-size: .75rem;
    backdrop-filter: blur(4px);
}

.info-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}

.field-label {
    font-size: .68rem;
    font-weight: 700;
    color: #6c757d;
    letter-spacing: .4px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 6px;
}
.field-readonly {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: .92rem;
    color: #343a40;
    min-height: 40px;
}

.strength-bar {
    height: 4px;
    flex: 1;
    border-radius: 4px;
    background: #e9ecef;
    transition: background .3s;
}

.bg-success-light   { background: #d4edda; }
.bg-warning-light   { background: #fff3cd; }
.bg-info-light      { background: #d1ecf1; }
.bg-secondary-light { background: #e2e3e5; }
</style>

@endsection