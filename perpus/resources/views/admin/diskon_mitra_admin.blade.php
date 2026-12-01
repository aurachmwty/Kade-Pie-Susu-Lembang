@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="fas fa-percentage me-2 text-orange"></i>
            Pengaturan Promo & Diskon Mitra
        </h4>
        <a href="{{ route('admin.diskon.mitra.refresh') }}"
           class="btn btn-success fw-bold px-3 rounded-pill"
           onclick="return confirm('Sinkronisasi promo dari tabel voucher mitra?')">
            <i class="fas fa-sync-alt me-1"></i> Refresh
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4"
             style="border-radius:12px;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Judul Promo</th>
                        <th>Kode Voucher</th>
                        <th>Besar Diskon</th>
                        <th>Min. Box</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promo as $p)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $p->judul }}</div>
                            <small class="text-muted">{{ Str::limit($p->deskripsi, 50) }}</small>
                        </td>
                        <td><code class="fw-bold text-primary">{{ $p->kode_voucher_mitra }}</code></td>
                        <td class="fw-bold text-danger">{{ $p->besar_diskon }}</td>
                        <td>{{ $p->min_box ?? 50 }} Box</td>
                        <td>
                            <span class="badge rounded-pill
                                {{ $p->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning fw-bold text-white px-3 rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editPromoMitra{{ $p->id }}">
                                <i class="fas fa-edit me-1"></i> Edit Promo
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="editPromoMitra{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
                                <form action="{{ route('admin.update.promo.mitra', $p->id) }}"
                                      method="POST">
                                    @csrf
                                    <div class="modal-header border-0">
                                        <h5 class="fw-bold">Edit {{ $p->judul }}</h5>
                                        <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">
                                                KODE VOUCHER
                                            </label>
                                            <input type="text" class="form-control bg-light"
                                                   value="{{ $p->kode_voucher_mitra }}"
                                                   readonly disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">
                                                BESAR DISKON
                                            </label>
                                            <input type="text" class="form-control bg-light"
                                                   value="{{ $p->besar_diskon }}"
                                                   readonly disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">
                                                STATUS VOUCHER
                                            </label>
                                            <input type="text" class="form-control bg-light"
                                                   value="{{ $p->status }}"
                                                   readonly disabled>
                                        </div>
                                        <hr class="my-3">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Judul Promo</label>
                                            <input type="text" name="judul" class="form-control"
                                                   value="{{ $p->judul }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Deskripsi Singkat</label>
                                            <textarea name="deskripsi" class="form-control"
                                                      rows="2" required>{{ $p->deskripsi }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit"
                                                class="btn btn-warning w-100 fw-bold text-white rounded-pill">
                                            Simpan Perubahan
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
                            Belum ada promo mitra. Tambah voucher lalu klik Refresh.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.text-orange { color: #fd7e14; }
</style>
@endsection