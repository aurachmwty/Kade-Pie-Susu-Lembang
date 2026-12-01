@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" 
             role="alert" style="border-radius:12px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">
            <i class="fas fa-tags text-orange me-2"></i>
            Manajemen Harga Grosir Mitra
        </h4>
        <button type="button" class="btn btn-primary fw-bold shadow-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#modalTambahProdukMitra" 
                style="border-radius:10px;">
            <i class="fas fa-plus me-2"></i> Tambah Produk
        </button>
    </div>

    {{-- Info Harga Tier Saat Ini --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100" 
                 style="border-radius:14px;border-left:5px solid #e67e22 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:12px;background:#fff3cd;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-tag fa-lg" style="color:#e67e22;"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Tier 1 (Min. 24 Box)</small>
                        <h4 class="fw-black mb-0" style="color:#e67e22;">Harga : Rp 16.000</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100" 
                 style="border-radius:14px;border-left:5px solid #198754 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:12px;background:#d4edda;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-percentage fa-lg text-success"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Tier 2 (Min. 100 Box)</small>
                        <h4 class="fw-black mb-0 text-success">Harga : Rp 15.000</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Produk --}}
    <div class="row">
        @forelse($produk as $p)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:20px;overflow:hidden;">
                <div class="position-relative">
                    <img src="{{ asset('gambar/' . $p->gambar) }}" 
                         class="card-img-top" 
                         style="height:180px;object-fit:cover;" 
                         alt="{{ $p->nama_produk }}">
                    <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark opacity-75">
                        {{ $p->nama_produk }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column">
                    <h6 class="text-muted small fw-bold text-uppercase mb-2">Konfigurasi Harga Grosir</h6>
                    
                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Harga Tier 1:</span>
                            <span class="fw-bold" style="color:#e67e22;">Rp {{ number_format($p->harga_grosir_1 ?? 16000, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="small">Harga Tier 2:</span>
                            <span class="fw-bold text-success">Rp {{ number_format($p->harga_grosir_2 ?? 15000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Tombol Edit Harga --}}
                    <button type="button" 
                            class="btn btn-outline-warning fw-bold shadow-sm w-100" 
                            style="border-radius:10px;"
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditHarga{{ $p->id }}">
                        <i class="fas fa-pencil-alt me-1"></i> Ubah Harga Grosir
                    </button>
                    <form action="{{ route('admin.hapus.produk.mitra', $p->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk mitra ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-outline-danger fw-bold shadow-sm w-100" 
                                style="border-radius:10px;">
                            <i class="fas fa-trash-alt me-1"></i> Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Edit Harga --}}
        <div class="modal fade" id="modalEditHarga{{ $p->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold">Ubah Harga: {{ $p->nama_produk }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    {{-- Form ini hanya mengirim data harga --}}
                    <form action="{{ route('admin.update.harga', $p->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-body">
                            <p class="text-muted small mb-4">Atur harga khusus mitra untuk produk ini tanpa mengubah data stok.</p>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Harga Tier 1 (Min. 24 Box)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">Rp</span>
                                    <input type="number" name="harga_grosir_1" class="form-control border-start-0" 
                                           value="{{ $p->harga_grosir_1 ?? 16000 }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Harga Tier 2 (Min. 100 Box)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">Rp</span>
                                    <input type="number" name="harga_grosir_2" class="form-control border-start-0" 
                                           value="{{ $p->harga_grosir_2 ?? 15000 }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" 
                                    class="btn btn-warning w-100 text-white fw-bold py-2" 
                                    style="border-radius:12px;">
                                Perbarui Harga Grosir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-tags fa-3x mb-3 d-block opacity-25"></i>
            Belum ada produk untuk diatur harganya.
        </div>
        @endforelse
    </div>
</div>

{{-- MODAL FORM TAMBAH PRODUK MITRA BARU --}}
<div class="modal fade" id="modalTambahProdukMitra" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Produk Mitra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            {{-- Action form diarahkan ke route simpan produk mitra --}}
            <form action="{{ route('admin.simpan.produk.mitra') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label small fw-bold">Nama Produk Rasa Baru</label>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Blueberry" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Harga Tier 1 (Min. 24 Box)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">Rp</span>
                                <input type="number" name="harga_grosir_1" class="form-control border-start-0" placeholder="16000" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Harga Tier 2 (Min. 100 Box)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">Rp</span>
                                <input type="number" name="harga_grosir_2" class="form-control border-start-0" placeholder="15000" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Gambar Produk</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100 text-white fw-bold py-2" style="border-radius:12px;">
                        <i class="fas fa-save me-1"></i> Simpan Produk Mitra
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.text-orange { color: #fd7e14; }
.fw-black { font-weight: 900; }
.border-dashed { border-style: dashed !important; }
</style>
@endsection