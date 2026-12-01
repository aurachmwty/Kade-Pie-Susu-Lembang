@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert" style="border-radius:10px;border:none;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ===================== MANAJER & OWNER ===================== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1"><i class="fas fa-shield-alt me-2 text-danger"></i>Manajer & Owner</h6>
                    <p class="text-muted small mb-0">Akun pengelola sistem KaDe Pie Susu</p>
                </div>
                <button type="button" class="btn btn-danger btn-sm fw-bold shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalTambahPengelola">
                    <i class="fas fa-plus me-1"></i> Tambah Pengelola
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Nama</th>
                            <th class="text-center" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Username</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Role</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Email</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Status</th>
                            <th class="text-center" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengelola as $admin)
                            @php
                                $parts = explode(' ', trim($admin->nama_lengkap));
                                $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                
                                // Kondisi Badge Baru untuk Manajer dan Owner
                                if($admin->role === 'manajer') {
                                    $badgeColor = '#e74c3c'; $icon = 'fa-user-tie'; $roleText = 'MANAJER';
                                } elseif($admin->role === 'owner') {
                                    $badgeColor = '#f1c40f'; $icon = 'fa-crown'; $roleText = 'OWNER';
                                } 
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width:38px;height:38px;border-radius:50%;background:{{ $badgeColor }};font-size:0.8rem;">{{ $inisial }}</div>
                                        <strong>{{ $admin->nama_lengkap }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted fw-bold">{{ $admin->username }}</span>
                                </td>
                                <td><span class="badge px-3 py-2 text-white" style="background:{{ $badgeColor }};border-radius:8px;font-size:0.7rem;"><i class="fas {{ $icon }} me-1"></i> {{ $roleText }}</span></td>
                                <td><span class="text-muted small">{{ $admin->email }}</span></td>
                                <td><span class="text-success small fw-bold"><i class="fas fa-circle me-1" style="font-size:0.5rem;"></i>Aktif</span></td>
                                <td class="text-center">        
                                    {{-- Tombol Edit --}}
                                    <button class="btn btn-sm btn-light border shadow-sm me-1" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalEditPengelola{{ $admin->id }}">
                                        <i class="fas fa-edit text-warning"></i>
                                    </button>
                                    {{-- Tombol Hapus --}}
                                    <button class="btn btn-sm btn-light border shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalHapusPengelola{{ $admin->id }}">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>

                             {{-- MODAL TAMBAH PENGELOLA --}}
                            <div class="modal fade" id="modalTambahPengelola" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold mb-0">Tambah Pengelola Baru</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.simpan.pengelola') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Admin baru" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Username</label>
                                                    <input type="text" name="username" class="form-control" placeholder="Username untuk login" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Email</label>
                                                    <input type="email" name="email" class="form-control" placeholder="email@kade.com" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Role Hak Akses</label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="manajer">Manajer</option>
                                                        <option value="owner">Owner</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Password</label>
                                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-danger w-100 fw-bold py-2" style="border-radius:10px;">Simpan Akun Baru</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- MODAL EDIT PENGELOLA --}}
                            <div class="modal fade" id="modalEditPengelola{{ $admin->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold mb-0">Edit Data Pengelola</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.update.pengelola', $admin->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" class="form-control" value="{{ $admin->nama_lengkap }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Username</label>
                                                    <input type="text" name="username" class="form-control" value="{{ $admin->username }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $admin->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Role Hak Akses</label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="manajer" {{ $admin->role == 'manajer' ? 'selected' : '' }}>Manajer</option>
                                                        <option value="owner" {{ $admin->role == 'owner' ? 'selected' : '' }}>Owner</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Ganti Password <span class="text-muted fw-normal">(Opsional)</span></label>
                                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-warning w-100 fw-bold py-2" style="border-radius:10px; color:white;">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- MODAL HAPUS PENGELOLA --}}
                            <div class="modal fade" id="modalHapusPengelola{{ $admin->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow" style="border-radius:20px;">
                                        <div class="modal-body text-center p-4">
                                            <i class="fas fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                                            <h6 class="fw-bold">Hapus Pengelola?</h6>
                                            <p class="text-muted small mb-4">Akun <strong>{{ $admin->nama_lengkap }}</strong> akan dihapus secara permanen dari sistem.</p>
                                            <form action="{{ route('admin.hapus.user', $admin->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold px-4 me-2">Hapus</button>
                                                <button type="button" class="btn btn-light btn-sm fw-bold px-4 border" data-bs-dismiss="modal">Batal</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===================== AKUN PELANGGAN RETAIL ===================== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1"><i class="fas fa-user me-2" style="color:#d35400;"></i>Akun Pelanggan Retail</h6>
                    <p class="text-muted small mb-0">Total {{ $pelanggan->count() }} pelanggan terdaftar</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Nama Pelanggan</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Kontak</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Level Member</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Total Poin</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Status Transaksi</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Bergabung</th>
                            <th class="text-center" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $p)
                            @php
                                if ($p->poin >= 5000) {
                                    $level = 'PLATINUM'; $badge = 'background:#8b7fc7;color:white;'; $icon = 'fa-gem';
                                } elseif ($p->poin >= 2000) {
                                    $level = 'GOLD'; $badge = 'background:#f39c12;color:white;'; $icon = 'fa-crown';
                                } else {
                                    $level = 'SILVER'; $badge = 'background:#b2bec3;color:white;'; $icon = 'fa-star';
                                }
                                $parts = explode(' ', trim($p->nama));
                                $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                
                                // MENGAMBIL HISTORI TRANSAKSI SECARA DINAMIS (Diperbaiki: user_id menjadi id_pelanggan)
                                $riwayat_p = \DB::table('pesanan')->where('id_pelanggan', $p->id)->orderBy('created_at', 'desc')->get();
                                $selesai_p = $riwayat_p->where('status', 'Selesai')->count();
                                $proses_p = $riwayat_p->where('status', '!=', 'Selesai')->count();
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#d35400,#f39c12);font-size:0.8rem;">{{ $inisial }}</div>
                                        <div>
                                            <p class="mb-0 fw-bold small">{{ $p->nama }}</p>
                                            <p class="mb-0 text-muted" style="font-size:0.75rem;">{{ $p->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><p class="mb-0 small"><i class="fab fa-whatsapp text-success me-1"></i>{{ $p->whatsapp ?? '-' }}</p></td>
                                <td>
                                    <span class="badge px-3 py-2" style="{{ $badge }}border-radius:8px;font-size:0.7rem;">
                                        <i class="fas {{ $icon }} me-1"></i>{{ $level }}
                                    </span>
                                </td>
                                <td><span class="fw-bold" style="color:#d35400;">{{ number_format($p->poin) }}</span> <span class="text-muted small">poin</span></td>
                                
                                {{-- Menampilkan status pesanan --}}
                                <td>
                                    <div class="fw-bold">{{ $p->total_pesanan }} <span class="text-muted fw-normal" style="font-size:0.7rem;">Total Order</span></div>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        <span class="badge bg-success" style="font-size:0.6rem;"><i class="fas fa-check me-1"></i>{{ $selesai_p }} Selesai</span>
                                        @if($proses_p > 0)
                                            <span class="badge bg-warning text-dark" style="font-size:0.6rem;"><i class="fas fa-clock me-1"></i>{{ $proses_p }} Proses</span>
                                        @endif
                                    </div>
                                </td>

                                <td><span class="text-muted small">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border shadow-sm me-1" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalPelanggan{{ $p->id }}" title="Lihat Histori Transaksi">
                                        <i class="fas fa-eye text-primary"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light border shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalHapusPelanggan{{ $p->id }}">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>Belum ada pelanggan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- MODAL PELANGGAN DI LUAR TABEL --}}
            @foreach($pelanggan as $p)
                @php
                    if ($p->poin >= 5000) {
                        $level = 'PLATINUM'; $badgeStyle = 'background-color: #343a40; color: #ffffff;'; $icon = 'fa-gem';
                    } elseif ($p->poin >= 2000) {
                        $level = 'GOLD'; $badgeStyle = 'background-color: #FFD700; color: #856404;'; $icon = 'fa-crown';
                    } else {
                        $level = 'SILVER'; $badgeStyle = 'background-color: #e2e3e5; color: #383d41;'; $icon = 'fa-medal';
                    }
                    
                    $parts = explode(' ', trim($p->nama));
                    $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                    
                    // Ambil kembali riwayat untuk modal (Diperbaiki: user_id menjadi id_pelanggan)
                    $riwayat_p = \DB::table('pesanan')->where('id_pelanggan', $p->id)->orderBy('created_at', 'desc')->get();
                @endphp

                {{-- Modal Detail Pelanggan (TERMASUK HISTORI) --}}
                <div class="modal fade" id="modalPelanggan{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow" style="border-radius:20px;">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="modal-title fw-bold">Detail Profil & Histori Retail</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- Bagian Kiri: Profil -->
                                    <div class="col-md-5 border-end">
                                        <div class="text-center mb-4">
                                            <div class="d-inline-flex align-items-center justify-content-center fw-bold text-white mb-2 shadow-sm" style="width:65px;height:65px;border-radius:50%;background:linear-gradient(135deg,#d35400,#f39c12);font-size:1.5rem;">{{ $inisial }}</div>
                                            <h5 class="fw-bold mb-0">{{ $p->nama }}</h5>
                                            <p class="text-muted small mb-2">{{ $p->email }}</p>
                                            <span class="badge px-3 py-2 shadow-sm" style="border-radius: 20px; {{ $badgeStyle }}">
                                                <i class="fas {{ $icon }} me-1"></i> Member {{ $level }}
                                            </span>
                                        </div>
                                        <ul class="list-group list-group-flush small">
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span class="text-muted">WhatsApp</span> <span class="fw-bold">{{ $p->whatsapp ?? '-' }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span class="text-muted">Poin Terkumpul</span> <span class="fw-bold text-warning"><i class="fas fa-star me-1"></i>{{ number_format($p->poin ?? 0, 0, ',', '.') }} Pts</span>
                                            </li>
                                            <li class="list-group-item px-0">
                                                <span class="text-muted d-block mb-1">Alamat Pengiriman:</span> 
                                                <span class="fw-bold">{{ $p->alamat ?? '-' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Bagian Kanan: Histori Transaksi -->
                                    <div class="col-md-7">
                                        <h6 class="fw-bold mb-3" style="color:#d35400;"><i class="fas fa-shopping-bag me-2"></i>Histori Transaksi Terakhir</h6>
                                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                            <table class="table table-sm table-bordered align-middle" style="font-size: 0.75rem;">
                                                <thead class="bg-light sticky-top">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>No. Order</th>
                                                        <th>Status</th>
                                                        <th class="text-end">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($riwayat_p as $rp)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($rp->created_at)->format('d M Y') }}</td>
                                                        <td class="fw-bold">{{ $rp->no_order ?? '-' }}</td>
                                                        <td>
                                                            @if($rp->status == 'Selesai')
                                                                <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Selesai</span>
                                                            @elseif($rp->status == 'Batal' || $rp->status == 'Dibatalkan')
                                                                <span class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i>Batal</span>
                                                            @else
                                                                <span class="text-warning text-dark fw-bold"><i class="fas fa-clock me-1"></i>{{ $rp->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end fw-bold">Rp {{ number_format($rp->total ?? 0, 0, ',', '.') }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat pesanan.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button class="btn btn-light btn-sm fw-bold w-100" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Hapus --}}
                <div class="modal fade" id="modalHapusPelanggan{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content border-0 shadow" style="border-radius:20px;">
                            <div class="modal-body text-center p-4">
                                <i class="fas fa-exclamation-triangle text-warning fa-2x mb-3"></i>
                                <h6 class="fw-bold">Hapus Pelanggan?</h6>
                                <p class="text-muted small mb-4">Data <strong>{{ $p->nama }}</strong> akan dihapus permanen.</p>
                                <form action="{{ route('admin.hapus.pelanggan', $p->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold px-4 me-2">Hapus</button>
                                    <button type="button" class="btn btn-light btn-sm fw-bold px-4" data-bs-dismiss="modal">Batal</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

    <!-- ===================== AKUN MITRA ===================== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1"><i class="fas fa-store me-2 text-success"></i>Akun Mitra Bisnis</h6>
                    <p class="text-muted small mb-0">Total {{ $mitra->count() }} mitra terdaftar</p>
                </div>
                <button type="button" class="btn btn-success btn-sm fw-bold shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalTambahMitra">
                    <i class="fas fa-plus me-1"></i> Tambah Mitra
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Nama Toko</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Pemilik</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">ID Mitra</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Kontak</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Status Transaksi</th>
                            <th style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Bergabung</th>
                            <th class="text-center" style="font-size:0.75rem;color:#6c757d;text-transform:uppercase;letter-spacing:1px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mitra as $m)
                            @php
                                $inisialM = strtoupper(substr($m->nama_toko, 0, 2));
                                
                                // MENGAMBIL HISTORI TRANSAKSI SECARA DINAMIS UNTUK MITRA
                                $riwayat_m = \DB::table('pesanan_mitra')->where('id_mitra', $m->mitra_id)->orderBy('created_at', 'desc')->get();
                                $selesai_m = $riwayat_m->where('status', 'Selesai')->count();
                                $proses_m = $riwayat_m->where('status', '!=', 'Selesai')->count();
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#27ae60,#2ecc71);font-size:0.8rem;">{{ $inisialM }}</div>
                                        <strong>{{ $m->nama_toko }}</strong>
                                    </div>
                                </td>
                                <td><span class="small">{{ $m->nama_pemilik }}</span></td>
                                <td><span class="badge bg-light text-dark border small">{{ $m->mitra_id ?? '-' }}</span></td>
                                <td><p class="mb-0 small"><i class="fab fa-whatsapp text-success me-1"></i>{{ $m->whatsapp }}</p></td>
                                
                                {{-- Menampilkan status pesanan Mitra --}}
                                <td>
                                    <div class="fw-bold">{{ $m->total_pesanan }} <span class="text-muted fw-normal" style="font-size:0.7rem;">Total Order</span></div>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        <span class="badge bg-success" style="font-size:0.6rem;"><i class="fas fa-check me-1"></i>{{ $selesai_m }} Selesai</span>
                                        @if($proses_m > 0)
                                            <span class="badge bg-warning text-dark" style="font-size:0.6rem;"><i class="fas fa-clock me-1"></i>{{ $proses_m }} Proses</span>
                                        @endif
                                    </div>
                                </td>

                                <td><span class="text-muted small">{{ \Carbon\Carbon::parse($m->created_at)->format('d M Y') }}</span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border shadow-sm me-1" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalMitra{{ $m->id }}" title="Lihat Histori Transaksi">
                                        <i class="fas fa-eye text-primary"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light border shadow-sm me-1" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalEditMitra{{ $m->id }}" title="Edit Data">
                                        <i class="fas fa-edit text-warning"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light border shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalHapusMitra{{ $m->id }}">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-store fa-2x mb-2 d-block opacity-25"></i>Belum ada mitra terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- MODAL MITRA DI LUAR TABEL --}}
            @foreach($mitra as $m)
                @php 
                $level = strtoupper($m->status ?? 'SILVER');
                        $badgeStyle = '';
                        $icon = 'fa-medal';
                        
                        // Menentukan warna badge berdasarkan level member
                        if($level == 'GOLD') {
                            $badgeStyle = 'background-color: #FFD700; color: #856404;';
                            $icon = 'fa-crown';
                        } elseif($level == 'PLATINUM') {
                            $badgeStyle = 'background-color: #343a40; color: #ffffff;';
                            $icon = 'fa-gem';
                        } else {
                            // Default / Silver
                            $badgeStyle = 'background-color: #e2e3e5; color: #383d41;'; 
                        }
                $inisialM = strtoupper(substr($m->nama_toko, 0, 2)); 

                // Ambil kembali riwayat untuk modal
                $riwayat_m = \DB::table('pesanan_mitra')->where('id_mitra', $m->mitra_id)->orderBy('created_at', 'desc')->get();
                @endphp

                {{-- Modal Detail Mitra (TERMASUK HISTORI) --}}
                <div class="modal fade" id="modalMitra{{ $m->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow" style="border-radius:20px;">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="modal-title fw-bold">Detail Profil & Histori Mitra</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- Bagian Kiri: Profil -->
                                    <div class="col-md-5 border-end">
                                        <div class="text-center mb-4">
                                            <div class="d-inline-flex align-items-center justify-content-center fw-bold text-white mb-2 shadow-sm" style="width:65px;height:65px;border-radius:50%;background:linear-gradient(135deg,#27ae60,#2ecc71);font-size:1.5rem;">{{ $inisialM }}</div>
                                            <h5 class="fw-bold mb-0">{{ $m->nama_toko }}</h5>
                                            <p class="text-muted small mb-2">ID: {{ $m->mitra_id ?? '-' }}</p>
                                            <span class="badge px-3 py-2 shadow-sm" style="border-radius: 20px; {{ $badgeStyle }}">
                                                <i class="fas {{ $icon }} me-1"></i> Member {{ $level }}
                                            </span>
                                        </div>
                                        <ul class="list-group list-group-flush small">
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span class="text-muted">Pemilik</span> <span class="fw-bold">{{ $m->nama_pemilik }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span class="text-muted">WhatsApp</span> <span class="fw-bold">{{ $m->whatsapp }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span class="text-muted">Poin Terkumpul</span> <span class="fw-bold text-warning"><i class="fas fa-star me-1"></i>{{ number_format($m->poin ?? 0, 0, ',', '.') }} Pts</span>
                                            </li>
                                            <li class="list-group-item px-0">
                                                <span class="text-muted d-block mb-1">Alamat Toko:</span> 
                                                <span class="fw-bold">{{ $m->alamat ?? '-' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Bagian Kanan: Histori Transaksi -->
                                    <div class="col-md-7">
                                        <h6 class="fw-bold mb-3 text-success"><i class="fas fa-boxes me-2"></i>Histori Transaksi B2B (Grosir)</h6>
                                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                            <table class="table table-sm table-bordered align-middle" style="font-size: 0.75rem;">
                                                <thead class="bg-light sticky-top">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>No. Order</th>
                                                        <th>Status</th>
                                                        <th class="text-end">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($riwayat_m as $rm)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($rm->created_at)->format('d M Y') }}</td>
                                                        <td class="fw-bold">{{ $rm->no_order ?? '-' }}</td>
                                                        <td>
                                                            @if($rm->status == 'Selesai')
                                                                <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Selesai</span>
                                                            @elseif($rm->status == 'Batal' || $rm->status == 'Dibatalkan')
                                                                <span class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i>Batal</span>
                                                            @else
                                                                <span class="text-warning text-dark fw-bold"><i class="fas fa-clock me-1"></i>{{ $rm->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end fw-bold">Rp {{ number_format($rm->total ?? 0, 0, ',', '.') }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat pesanan grosir.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button class="btn btn-light btn-sm fw-bold w-100" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Edit (BARU) --}}
                <div class="modal fade" id="modalEditMitra{{ $m->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="fw-bold mb-0">Edit Data Mitra</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('admin.update.mitra', $m->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Toko</label>
                                        <input type="text" name="nama_toko" class="form-control" value="{{ $m->nama_toko }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Pemilik</label>
                                        <input type="text" name="nama_pemilik" class="form-control" value="{{ $m->nama_pemilik }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nomor WhatsApp</label>
                                        <input type="number" name="whatsapp" class="form-control" value="{{ $m->whatsapp }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control" rows="2" required>{{ $m->alamat }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-light fw-bold" style="border-radius:10px;" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning fw-bold px-4" style="border-radius:10px; color: white;">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Modal Hapus --}}
                <div class="modal fade" id="modalHapusMitra{{ $m->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content border-0 shadow" style="border-radius:20px;">
                            <div class="modal-body text-center p-4">
                                <i class="fas fa-exclamation-triangle text-warning fa-2x mb-3"></i>
                                <h6 class="fw-bold">Hapus Mitra?</h6>
                                <p class="text-muted small mb-4">Data <strong>{{ $m->nama_toko }}</strong> akan dihapus permanen.</p>
                                <form action="{{ route('admin.hapus.mitra', $m->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold px-4 me-2">Hapus</button>
                                    <button type="button" class="btn btn-light btn-sm fw-bold px-4" data-bs-dismiss="modal">Batal</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- MODAL TAMBAH MITRA BARU --}}
            <div class="modal fade" id="modalTambahMitra" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                        <div class="modal-header border-0 pb-0">
                            <h6 class="fw-bold mb-0">Tambah Mitra Baru</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.simpan.mitra') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Toko</label>
                                    <input type="text" name="nama_toko" class="form-control" placeholder="Contoh: Toko Oleh-oleh Berkah" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Pemilik</label>
                                    <input type="text" name="nama_pemilik" class="form-control" placeholder="Contoh: Budi Santoso" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nomor WhatsApp</label>
                                    <input type="number" name="whatsapp" class="form-control" placeholder="0812xxxxxx" required>
                                    <small class="text-muted" style="font-size:0.7rem;">Gunakan format 08...</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat toko..." required></textarea>
                                </div>
                                <div class="p-3 bg-light rounded-3">
                                    <label class="form-label small fw-bold text-success"><i class="fas fa-key me-1"></i> Pengaturan Akses Login</label>
                                    <p class="small text-muted mb-2">Password Default (Bisa diubah oleh mitra nantinya)</p>
                                    <input type="text" name="password" class="form-control form-control-sm" value="password123" required>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" class="btn btn-success w-100 fw-bold py-2" style="border-radius:10px;">Simpan Mitra</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .table thead th { border:none; }
    .table tbody tr { border-bottom:1px solid #f8f9fa; transition:0.2s; }
    .table tbody tr:hover { background-color:#fffaf5; }
</style>
@endsection