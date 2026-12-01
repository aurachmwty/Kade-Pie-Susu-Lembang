@extends('pelanggan.dashboard')

@section('konten_dashboard')
<div class="container-fluid">
    {{-- Header Katalog --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-orange mb-0"><i class="fas fa-box-open me-2"></i> Katalog Produk KaDe</h4>
            <p class="text-muted small">Varian rasa Pie Susu Lembang terbaik untuk kamu</p>
        </div>
        {{-- Satu tombol utama tetap ada di atas jika pelanggan ingin mulai memesan --}}
        <a href="{{ url('/dashboard-pelanggan') }}" class="btn btn-warning text-white fw-bold shadow-sm px-4" style="border-radius: 10px;">
            <i class="fas fa-shopping-cart me-2"></i> Mulai Pesan
        </a>
    </div>

    <div class="row g-4">
        {{-- Loop Data dari Database --}}
        @foreach($produk as $p)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; overflow: hidden; transition: 0.3s;">
                
                {{-- Bagian Gambar & Label Status --}}
                <div class="position-relative">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#popImage{{ $p->id }}">
                        <img src="{{ asset('gambar/' . $p->gambar) }}" class="card-img-top img-hover" alt="{{ $p->nama_produk }}" style="height: 250px; object-fit: cover;">
                    </a>
                    
                    {{-- Status Formal (Sinkron dengan Stok Admin) --}}
                    @if($p->stok > 0)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-success shadow-sm px-3 py-2" style="border-radius: 10px; font-size: 0.75rem;">
                            <i class="fas fa-check-circle me-1"></i> TERSEDIA
                        </span>
                    @else
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger shadow-sm px-3 py-2" style="border-radius: 10px; font-size: 0.75rem;">
                            <i class="fas fa-times-circle me-1"></i> HABIS TERJUAL
                        </span>
                    @endif
                </div>

                {{-- Bagian Informasi Produk (Tanpa Tombol) --}}
                <div class="card-body d-flex flex-column text-center pb-4">
                    <h5 class="fw-bold mb-1">{{ $p->nama_produk }}</h5>
                    <p class="text-muted small flex-grow-1 mb-3">{{ $p->deskripsi }}</p>
                    
                    <div class="bg-light p-3 rounded-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-orange fs-5">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                            <span class="badge bg-white text-muted border px-3 py-2" style="border-radius: 8px;">Isi {{ $p->isi ?? '7 pcs' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Zoom Gambar --}}
        <div class="modal fade" id="popImage{{ $p->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0 text-center">
                        <img src="{{ asset('gambar/' . $p->gambar) }}" class="img-fluid rounded-4 shadow-lg">
                        <div class="mt-3">
                            <button type="button" class="btn btn-light btn-sm fw-bold px-4 shadow" data-bs-dismiss="modal" style="border-radius: 20px;">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .img-hover { transition: 0.5s; cursor: zoom-in; }
    .img-hover:hover { transform: scale(1.08); filter: brightness(85%); }
    .card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1) !important; }
    .text-orange { color: #fd7e14; }
</style>
@endsection