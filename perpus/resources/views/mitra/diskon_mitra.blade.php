@extends('mitra.dashboard_mitra')

@section('konten_mitra')
<div class="container-fluid">
    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0">
            <i class="fas fa-percentage me-2"></i>Promo & Diskon Kade Mitra
        </h4>
    </div>

    {{-- Banner Promo --}}
    <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center p-3" style="border-radius: 12px; background-color: #fff3cd;">
        <i class="fas fa-bullhorn me-3 text-warning fa-lg"></i>
        <div class="fw-bold text-dark">Promo Spesial Mitra Bulan Ini!</div>
    </div>

    <div class="row">
        @forelse($promos as $p)
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                    <div class="d-flex align-items-stretch">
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
                            <div class="card-body h-100 d-flex flex-column justify-content-center">
                                <h5 class="fw-bold mb-1">{{ $p->judul }}</h5>
                                <p class="text-muted small mb-3">{{ $p->deskripsi }}</p>
                                
                                {{-- Kontainer Kode Voucher --}}
                                <div class="bg-light p-2 rounded border-dashed text-center mb-2" onclick="copyCode('{{ $p->kode_voucher_mitra }}')" style="cursor: pointer;">
                                    <span class="fw-bold text-orange" style="letter-spacing: 1px;">{{ $p->kode_voucher_mitra }}</span>
                                </div>

                                {{-- Min Box dipindah ke sini (di bawah kode voucher) --}}
                                @if($p->min_box > 0)
                                    <div class="text-center">
                                        <span class="badge bg-light text-muted border small">Min. Box: {{ $p->min_box }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4072/4072217.png" width="100" class="opacity-25 mb-3">
                <p class="text-muted">Belum ada promo tersedia untuk mitra saat ini.</p>
            </div>
        @endforelse
    </div>

    {{-- Info Cara Pakai --}}
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center p-3 mt-2" style="border-radius: 12px; background-color: #e0f7fa;">
        <i class="fas fa-info-circle me-3 text-info"></i>
        <div class="small text-dark">
            <strong>Cara Menggunakan Voucher:</strong><br>
            Salin kode voucher di atas dan masukkan pada kolom <strong>"Kode Voucher"</strong> saat melakukan pemesanan di menu pesanan grosir.
        </div>
    </div>
</div>

<script>
    function copyCode(code) {
        navigator.clipboard.writeText(code);
        alert("Kode voucher " + code + " berhasil disalin!");
    }
</script>

<style>
    .text-orange { color: #e67e22 !important; }
    .bg-orange { background-color: #e67e22 !important; }
    
    .promo-code-wrap {
        border: 2px dashed #e67e22;
        background-color: #fffaf5;
        border-radius: 8px;
        transition: all 0.2s;
    }
    
    .promo-code-wrap:hover {
        background-color: #fff3e0;
        transform: scale(1.02);
    }

    /* Tambahan agar warna background box kiri bisa mengikuti database jika mau */
    /* Namun untuk identitas Kade, kita gunakan orange pekat seperti foto */
</style>
@endsection