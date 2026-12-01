@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Manajemen Voucher Mitra</h4>
        <button class="btn btn-dark px-4" style="border-radius:10px;"
                data-bs-toggle="modal" data-bs-target="#tambahVoucherMitra">
            <i class="fas fa-plus-circle me-1"></i> Tambah Voucher Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"
             style="border-radius:12px;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Voucher</th>
                        <th>Potongan</th>
                        <th>Min. Box</th>
                        <th>Berlaku Hingga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $v)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark border fw-bold">
                                {{ $v->kode_voucher_mitra }}
                            </span>
                        </td>
                        <td>
                            <span class="text-danger fw-bold">
                                {{ $v->tipe_potongan == 'persen'
                                    ? $v->jumlah_potongan . '%'
                                    : 'Rp ' . number_format($v->jumlah_potongan, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>{{ number_format($v->min_box, 0) }} Box</td>
                        <td>{{ \Carbon\Carbon::parse($v->berlaku_hingga)->format('d M Y') }}</td>
                        <td>
                            <span class="badge rounded-pill
                                {{ $v->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $v->status }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editVoucherMitra{{ $v->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form action="{{ route('admin.hapus.voucher.mitra', $v->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus voucher mitra ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="editVoucherMitra{{ $v->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
                                <form action="{{ route('admin.update.voucher.mitra', $v->id) }}"
                                      method="POST">
                                    @csrf
                                    <div class="modal-header border-0">
                                        <h5 class="fw-bold">Edit Voucher Mitra</h5>
                                        <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">KODE VOUCHER</label>
                                            <input type="text" name="kode_voucher_mitra"
                                                   class="form-control"
                                                   value="{{ $v->kode_voucher_mitra }}" required
                                                   oninput="this.value=this.value.toUpperCase()">
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label small fw-bold">TIPE</label>
                                                <select name="tipe_potongan" class="form-select">
                                                    <option value="persen"
                                                        {{ $v->tipe_potongan == 'persen' ? 'selected' : '' }}>
                                                        Persen (%)
                                                    </option>
                                                    <option value="nominal"
                                                        {{ $v->tipe_potongan == 'nominal' ? 'selected' : '' }}>
                                                        Nominal (Rp)
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="form-label small fw-bold">JUMLAH</label>
                                                <input type="number" name="jumlah_potongan"
                                                       class="form-control"
                                                       value="{{ $v->jumlah_potongan }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">MINIMUM BOX</label>
                                            <input type="number" name="min_box"
                                                   class="form-control"
                                                   value="{{ $v->min_box }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">BERLAKU HINGGA</label>
                                            <input type="date" name="berlaku_hingga"
                                                   class="form-control"
                                                   value="{{ $v->berlaku_hingga }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">STATUS</label>
                                            <select name="status" class="form-select">
                                                <option value="Aktif"
                                                    {{ $v->status == 'Aktif' ? 'selected' : '' }}>
                                                    Aktif
                                                </option>
                                                <option value="Non-Aktif"
                                                    {{ $v->status == 'Non-Aktif' ? 'selected' : '' }}>
                                                    Non-Aktif
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit"
                                                class="btn btn-warning w-100 fw-bold text-white"
                                                style="border-radius:10px;">
                                            UPDATE VOUCHER
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-tag fa-2x mb-2 d-block opacity-25"></i>
                            Belum ada voucher mitra.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="tambahVoucherMitra" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <form action="{{ route('admin.simpan.voucher.mitra') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Tambah Voucher Mitra Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">KODE VOUCHER</label>
                        <input type="text" name="kode_voucher_mitra" class="form-control"
                               placeholder="Contoh: MITRAGOLD10" required
                               oninput="this.value=this.value.toUpperCase()">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">TIPE POTONGAN</label>
                            <select name="tipe_potongan" class="form-select">
                                <option value="persen">Persen (%)</option>
                                <option value="nominal">Nominal (Rp)</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">JUMLAH POTONGAN</label>
                            <input type="number" name="jumlah_potongan"
                                   class="form-control" placeholder="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">MINIMUM BOX</label>
                        <input type="number" name="min_box" class="form-control"
                               value="50" required>
                        <small class="text-muted">Min. box untuk menggunakan voucher ini</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">BERLAKU HINGGA</label>
                        <input type="date" name="berlaku_hingga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">STATUS</label>
                        <select name="status" class="form-select">
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2"
                            style="border-radius:10px;">
                        <i class="fas fa-plus me-2"></i>Simpan Voucher Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection