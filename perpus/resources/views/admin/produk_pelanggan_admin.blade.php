@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Header & Tombol Tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0"><i class="fas fa-box-open text-orange me-2"></i>Manajemen Produk & Stok Retail</h4>
        {{-- ID Target: #modalTambahRasa --}}
        <button class="btn btn-dark px-4 shadow-sm" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#modalTambahRasa">
            <i class="fas fa-plus me-2"></i> Tambah Rasa Baru
        </button>
    </div>
    
    <div class="row">
        @foreach($produk as $p)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; overflow: hidden;">
                <div class="position-relative">
                    <img src="{{ asset('gambar/' . $p->gambar) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    
                    {{-- Badge Status Otomatis --}}
                    @if($p->stok > 0)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-success shadow-sm px-3 py-2">TERSEDIA</span>
                    @else
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger shadow-sm px-3 py-2">HABIS TERJUAL</span>
                    @endif
                </div>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-1">{{ $p->nama_produk }}</h5>
                    <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($p->deskripsi, 60) }}</p>
                    
                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small text-muted">Harga:</span>
                            <span class="fw-bold text-success">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="small text-muted">Stok:</span>
                            <span class="fw-bold {{ $p->stok <= 0 ? 'text-danger' : 'text-dark' }}">{{ $p->stok }} Unit</span>
                        </div>
                    </div>

                    <div class="btn-group w-100 gap-2">
                        {{-- Tombol Edit Stok --}}
                        <button type="button" class="btn btn-warning text-white fw-bold shadow-sm" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">
                            <i class="fas fa-edit me-1"></i> Edit
                        </button>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('admin.hapus.produk', $p->id) }}" method="POST" onsubmit="return confirm('Hapus varian ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger shadow-sm" style="border-radius: 10px;"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT STOK (DI DALAM LOOP) --}}
        <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold">Update Varian: {{ $p->nama_produk }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.update.produk', $p->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control" value="{{ $p->nama_produk }}" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="{{ $p->harga }}" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold">Jumlah Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $p->stok }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan rasa produk...">{{ $p->deskripsi }}</textarea>
                        </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="1" {{ $p->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="0" {{ $p->status == 'Habis Terjual' ? 'selected' : '' }}>Habis Terjual</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Ganti Foto (Opsional)</label>
                                <input type="file" name="gambar" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-warning w-100 text-white fw-bold py-2" style="border-radius: 12px;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- MODAL TAMBAH RASA BARU (WAJIB DI LUAR LOOP) --}}
<div class="modal fade" id="modalTambahRasa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Varian Rasa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.simpan.produk') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Varian</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Pie Susu Cokelat Keju" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Harga Jual</label>
                            <input type="number" name="harga" class="form-control" placeholder="21000" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" placeholder="100" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan rasa produk..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="1">Tersedia</option>
                            <option value="0">Habis Terjual</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Foto Produk</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-dark w-100 py-2" style="border-radius: 12px;">Simpan Rasa Baru</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .text-orange { color: #fd7e14; }
    .btn-warning:hover { background-color: #e67300; border-color: #e67300; }
</style>
@endsection