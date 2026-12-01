@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Manajemen Voucher</h4>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#tambahVoucher">
            <i class="fas fa-plus-circle me-1"></i> Tambah Voucher Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Voucher</th>
                        <th>Potongan</th>
                        <th>Min. Belanja</th>
                        <th>Berlaku Hingga</th>
                        <th>Status</th>
                        <th>Khusus Pengguna Baru</th> {{-- Tambahan Header --}}
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $v)
                    <tr>
                        <td><span class="badge bg-light text-dark border fw-bold">{{ $v->kode_voucher }}</span></td>
                        <td>
                            <span class="text-danger fw-bold">
                                {{ $v->tipe_potongan == 'persen' ? $v->jumlah_potongan . '%' : 'Rp ' . number_format($v->jumlah_potongan, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($v->min_belanja, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($v->berlaku_hingga)->format('d M Y') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $v->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $v->status }}
                            </span>
                        </td>
                        <td> {{-- Tambahan Data Tabel --}}
                            <span class="badge {{ $v->khusus_pengguna_baru == 'Tidak' ? 'bg-info text-dark' : 'bg-light text-secondary border' }}">
                                {{ $v->khusus_pengguna_baru }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editVoucher{{ $v->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form action="{{ route('admin.hapus.voucher', $v->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus voucher ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- MODAL EDIT VOUCHER --}}
                    <div class="modal fade" id="editVoucher{{ $v->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.update.voucher', $v->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="fw-bold">Edit Voucher</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">KODE VOUCHER</label>
                                            <input type="text" name="kode_voucher" class="form-control" value="{{ $v->kode_voucher }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label small fw-bold">TIPE</label>
                                                <select name="tipe_potongan" class="form-select">
                                                    <option value="persen" {{ $v->tipe_potongan == 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                                    <option value="nominal" {{ $v->tipe_potongan == 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                                                </select>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="form-label small fw-bold">JUMLAH POTONGAN</label>
                                                <input type="number" name="jumlah_potongan" class="form-control" value="{{ $v->jumlah_potongan }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">MINIMAL BELANJA (Rp)</label>
                                            <input type="number" name="min_belanja" class="form-control" value="{{ $v->min_belanja }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">BERLAKU HINGGA</label>
                                            <input type="date" name="berlaku_hingga" class="form-control" value="{{ $v->berlaku_hingga }}" required>
                                        </div>
                                        
                                        {{-- Tambahan Input Edit Pengguna Baru --}}
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">KHUSUS PENGGUNA BARU?</label>
                                            <select name="khusus_pengguna_baru" class="form-select" required>
                                                <option value="Tidak" {{ $v->khusus_pengguna_baru == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                                <option value="Ya" {{ $v->khusus_pengguna_baru == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">STATUS</label>
                                            <select name="status" class="form-select">
                                                <option value="Aktif" {{ $v->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Non-Aktif" {{ $v->status == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-warning w-100 fw-bold">UPDATE VOUCHER</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada voucher tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH VOUCHER PELANGGAN --}}
<div class="modal fade" id="tambahVoucher" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="fw-bold mb-0">Tambah Voucher Pelanggan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="{{ route('admin.simpan.voucher') }}" method="POST">
                @csrf
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Voucher</label>
                        <input type="text" name="kode_voucher" class="form-control text-uppercase" placeholder="Contoh: PELANGGANBARU" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Tipe Potongan</label>
                            <select name="tipe_potongan" class="form-select" required>
                                <option value="persen">Persen (%)</option>
                                <option value="nominal">Nominal (Rp)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Jumlah Potongan</label>
                            <input type="number" name="jumlah_potongan" class="form-control" placeholder="Contoh: 10 atau 15000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Minimal Belanja (Rp)</label>
                        <input type="number" name="min_belanja" class="form-control" placeholder="Contoh: 50000" value="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Berlaku Hingga</label>
                        <input type="date" name="berlaku_hingga" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Khusus Pengguna Baru?</label>
                        <select name="khusus_pengguna_baru" class="form-select" required>
                            <option value="Tidak">Tidak (Berlaku untuk semua)</option>
                            <option value="Ya">Ya (Hanya pengguna baru)</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light fw-bold" style="border-radius:10px;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" style="border-radius:10px;">Simpan Voucher</button>
                </div>
            </form>
            
        </div>
    </div>
</div>
@endsection