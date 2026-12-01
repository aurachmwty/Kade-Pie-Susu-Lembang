@extends('mitra.dashboard_mitra')

@section('konten_mitra')
<div class="card card-mitra border-0 shadow-sm p-4" style="border-radius: 15px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0">
            <i class="fas fa-boxes me-2"></i> Form Order Stok Grosir
        </h4>
        <span class="badge bg-light text-dark border p-2">
            <i class="fas fa-tags me-1 text-primary"></i> Tiering Price Active
        </span>
    </div>

    <form action="{{ url('/simpan-pesanan-mitra') }}" method="POST">
        @csrf
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="py-3">Visual & Varian Produk</th>
                        <th class="text-center py-3" style="width: 250px;">Jumlah (Box)</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- LOOPING PRODUK DINAMIS DARI DATABASE --}}
                    @foreach($produk as $p)
                    <tr>
                        <td class="py-2">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('gambar/' . $p->gambar) }}" alt="{{ $p->nama_produk }}" class="rounded shadow-sm me-3" style="width: 70px; height: 70px; object-fit: cover; border: 2px solid #fff5e6;">
                                <div>
                                    <strong class="text-dark d-block">{{ $p->nama_produk }}</strong>
                                    <small class="text-muted d-block mb-1">Isi {{ $p->isi ?? 7 }} Pcs / Box</small>
                                    
                                    <div class="mt-1">
                                        <span class="badge bg-light text-success border border-success me-1" style="font-size: 11px;">
                                            <i class="fas fa-tag"></i> Min. 24 Box: Rp 16.000
                                        </span>
                                        <span class="badge bg-light text-primary border border-primary" style="font-size: 11px;">
                                            <i class="fas fa-star"></i> Min. 100 Box: Rp 15.000
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                {{-- PERUBAHAN PENTING: name berubah menjadi array qty[id] --}}
                                <input type="number" name="qty[{{ $p->id }}]" class="form-control form-control-lg text-center border-warning" value="{{ old('qty.' . $p->id, 0) }}" min="0">
                                <span class="input-group-text bg-warning text-white border-warning fw-bold">Box</span>
                            </div>
                            <small class="text-danger fw-bold d-block mt-1" style="font-size: 10px;">*Minimal order 24 box jika ingin memesan varian ini</small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- SISA KODEMU (VOUCHER & TOMBOL SUBMIT) TETAP SAMA SEPERTI SEBELUMNYA --}}
        <div class="row mt-4 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-success">PAKAI KODE VOUCHER GROSIR</label>
                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                    <span class="input-group-text bg-white border-end-0 text-success"><i class="fas fa-ticket-alt"></i></span>
                    <input type="text" name="kode_voucher" class="form-control bg-white border-start-0 py-2 text-uppercase" placeholder="Ketik kode promo di sini" value="{{ old('kode_voucher', request('kode_voucher')) }}">
                    <button class="btn btn-success px-4 fw-bold" type="submit" formmethod="POST" formaction="{{ route('mitra.cek.voucher') }}">CEK</button>
                </div>
                
                @if(session('error_voucher'))
                    <small class="text-danger mt-2 d-block fw-bold"><i class="fas fa-times-circle me-1"></i> {{ session('error_voucher') }}</small>
                @elseif(session('success_voucher'))
                    <small class="text-success mt-2 d-block fw-bold"><i class="fas fa-check-circle me-1"></i> {{ session('success_voucher') }}</small>
                @endif
            </div>
        </div>

        <div class="row mt-4 align-items-center border-top pt-4">
            <div class="col-md-7 mb-3 mb-md-0">
                <div class="alert alert-warning border-0 p-3 mb-0" style="background-color: #fff8e1; border-radius: 10px;">
                    <i class="fas fa-info-circle me-2 text-warning fa-lg"></i>
                    <small class="text-muted">Harga Grosir otomatis terhitung saat kamu mencapai jumlah minimal (50/100 box per varian) di keranjang. Harga belum termasuk ongkos kirim.</small>
                </div>
            </div>
            <div class="col-md-5 text-md-end text-center">
                <button type="submit" class="btn btn-warning btn-lg px-4 fw-bold text-white shadow-sm w-100" style="border-radius: 12px; font-size: 16px;">
                    <i class="fas fa-truck-loading me-2"></i> KIRIM PESANAN GROSIR
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #fff9f0;
    }
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button {  
        opacity: 1; /* Supaya tombol naik-turun angka selalu terlihat jelas */
    }
</style>
@endsection