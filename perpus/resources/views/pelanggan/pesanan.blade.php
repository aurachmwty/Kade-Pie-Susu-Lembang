@extends('pelanggan.dashboard')

<style>
    .text-orange { color: #d35400 !important; }
    .bg-light-orange { background-color: #fff9f4; }
    .product-card {
        border-radius: 15px;
        border: 1px solid #eee;
        transition: 0.3s;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }
    .img-product {
        border-radius: 15px;
        height: 200px;
        object-fit: cover;
    }
    .form-qty {
        background-color: #f8f9fa;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: bold;
    }
</style>

@section('konten_dashboard')
<div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
    @if(Session::has('login') || Session::has('login_pelanggan'))
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">Form Pemesanan Baru</h4>
            <a href="{{ url('/informasi-diskon') }}" class="text-decoration-none small fw-bold text-success">
                <i class="fas fa-tags"></i> Lihat Promo Tersedia
            </a>
        </div>

        <form action="{{ route('simpan.pesanan') }}" method="POST">
            @csrf
            
            <div class="row g-4">
                
                {{-- LOOPING PRODUK DINAMIS DARI DATABASE --}}
                @foreach($produk as $p)
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card shadow-sm h-100 p-2">
                        <img src="{{ asset('gambar/' . $p->gambar) }}" class="img-product w-100 mb-3" alt="{{ $p->nama_produk }}">
                        <div class="card-body p-2">
                            <h4 class="fw-bold mb-1">{{ $p->nama_produk }}</h4>
                            <h5 class="text-orange fw-bold mb-4">Rp {{ number_format($p->harga, 0, ',', '.') }} <span class="text-muted fw-normal">/ Kotak (Isi {{ $p->isi ?? 7 }})</span></h5>
                            
                            <label class="small fw-bold text-secondary mb-2">JUMLAH PESANAN</label>
                            
                            {{-- PENTING: Penamaan input form berupa Array berdasarkan ID Produk --}}
                            <input type="number" name="qty[{{ $p->id }}]" class="form-control form-qty text-center" value="{{ old('qty.' . $p->id, 0) }}" min="0">
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

            {{-- Bagian Voucher & Tombol Lanjut (Berada di luar looping) --}}
            <div class="row mt-5 border-top pt-4">
                <div class="col-md-6 mb-4">
                    <label class="form-label small fw-bold text-success">PAKAI KODE VOUCHER</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-success"><i class="fas fa-ticket-alt"></i></span>
                        <input type="text" name="kode_voucher" class="form-control bg-white border-start-0 py-2 text-uppercase" placeholder="Ketik kode promo di sini" value="{{ request('kode_voucher') }}">
                        <button class="btn btn-success px-4 fw-bold" type="submit" formmethod="GET" formaction="{{ route('pelanggan.cek.voucher') }}">CEK</button>
                    </div>
                    @if(session('error_voucher'))
                        <small class="text-danger mt-1 d-block fw-bold">{{ session('error_voucher') }}</small>
                    @elseif(session('success_voucher'))
                        <small class="text-success mt-1 d-block fw-bold">{{ session('success_voucher') }}</small>
                    @endif
                </div>

                <div class="col-md-6 text-md-end text-center mt-3 mt-md-0 d-flex flex-column justify-content-center">
                    <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm text-white fw-bold" style="border-radius: 50px;">
                        <i class="fas fa-shopping-cart me-2"></i> LANJUT KE PEMBAYARAN
                    </button>
                </div>
            </div>
        </form>
    @else
        <script>window.location = "{{ url('/pilih-akses') }}";</script>
    @endif
</div>
@endsection