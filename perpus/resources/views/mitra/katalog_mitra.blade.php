@extends('mitra.dashboard_mitra')

@section('konten_mitra')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="fas fa-tags text-orange me-2"></i> Katalog Harga Grosir KaDe Pie Susu</h4>
        <a href="{{ url('/dashboard-mitra') }}" class="btn btn-light text-orange fw-bold rounded-pill px-4 shadow-sm">
            Pesan Sekarang
        </a>
    </div>

    <div class="row g-4">
        {{-- SEKARANG MENGGUNAKAN LOOPING DARI DATABASE --}}
        @forelse($produk as $p)
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm overflow-hidden h-100 rounded-4 card-hover">
                
                {{-- Gambar diambil dari kolom 'gambar' di database --}}
                <img src="{{ asset('gambar/' . $p->gambar) }}" class="card-img-top" 
                     style="height:180px; object-fit:cover;" 
                     alt="Pie Susu {{ $p->nama_produk }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/400x300?text=Gambar+Tidak+Ada';">
                
                <div class="card-body p-3 text-center">
                    <h6 class="fw-bold mb-2">{{ $p->nama_produk }}</h6>
                    <small class="text-muted d-block mb-3">Isi 7 Pcs / Box</small>
                    
                    <div class="bg-light p-2 rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="fw-bold text-muted">Min. 24 Box</small>
                            {{-- Mengambil harga grosir 1 dari database --}}
                            <span class="text-orange fw-bold">
                                Rp {{ number_format($p->harga_grosir_1 ?? 16000, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="fw-bold text-muted">Min. 100 Box</small>
                            {{-- Mengambil harga grosir 2 dari database --}}
                            <span class="text-success fw-bold">
                                Rp {{ number_format($p->harga_grosir_2 ?? 15000, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Data produk belum tersedia.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .text-orange { color: #e67e22; }
    .card-hover:hover { transform: translateY(-10px); transition: 0.3s; }
    .rounded-4 { border-radius: 15px !important; }
</style>
@endsection