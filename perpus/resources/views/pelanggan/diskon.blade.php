@extends('pelanggan.dashboard')

@section('konten_dashboard')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0"><i class="fas fa-percentage me-2"></i> Promo & Diskon Kade</h4>
    </div>

    <div class="row g-4">
        {{-- LOOPING DATA DARI DATABASE --}}
        @forelse($promo as $p)
            @if($p->status == 'Aktif')
            <div class="col-md-6">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                    <div class="row g-0">
                        {{-- Bagian Visual Diskon --}}
                        <div class="col-4 d-flex align-items-center justify-content-center text-white" 
                             style="background: linear-gradient(45deg, #d35400, #f39c12); min-height: 140px;">
                            <div class="text-center">
                                <h2 class="fw-bold mb-0">{{ $p->besar_diskon }}</h2>
                                <small class="fw-bold">OFF</small>
                            </div>
                        </div>
                        {{-- Bagian Detail --}}
                        <div class="col-8">
                            <div class="card-body">
                                <h5 class="fw-bold mb-1">{{ $p->judul }}</h5>
                                <p class="text-muted small mb-3">{{ $p->deskripsi }}</p>
                                <div class="bg-light p-2 rounded border-dashed text-center">
                                    <span class="fw-bold text-orange" style="letter-spacing: 1px;">{{ $p->kode_voucher }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 shadow-sm p-5" style="border-radius: 15px;">
                    <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Saat ini belum ada promo yang tersedia. Pantau terus ya!</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="alert alert-info mt-5 border-0 shadow-sm d-flex align-items-start" style="border-radius: 12px;">
        <i class="fas fa-info-circle me-3 mt-1 text-primary"></i>
        <div>
            <h6 class="fw-bold mb-1">Cara Menggunakan Voucher:</h6>
            <p class="small mb-0 text-secondary">Salin kode voucher di atas dan masukkan pada kolom <strong>"Kode Voucher"</strong> saat melakukan pemesanan di menu pesanan.</p>
        </div>
    </div>
</div>

<style>
    .border-dashed { border: 2px dashed #e67e22; background-color: #fff9f4 !important; }
    .text-orange { color: #d35400 !important; }
</style>
@endsection