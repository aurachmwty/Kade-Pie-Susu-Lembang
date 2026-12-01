@extends('mitra.dashboard_mitra')

@section('konten_mitra')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- Card Utama dengan Border Oranye Khas KaDe --}}
            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                
                {{-- Header dengan Gradasi Warna Mitra --}}
                <div class="card-header border-0 py-4 text-center" style="background: linear-gradient(45deg, #FF9800, #FFC107);">
                    <h4 class="fw-bold text-white mb-0">
                        <i class="fas fa-qrcode me-2"></i> PEMBAYARAN PESANAN GROSIR
                    </h4>
                    <p class="text-white-50 small mb-0 mt-1">Selesaikan pembayaran untuk memproses produksi stok kamu</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    {{-- Alert Info Total --}}
                    <div class="alert text-center mb-4" style="background-color: #FFF8E1; border: 1px dashed #FFB300; border-radius: 15px;">
                        <span class="text-muted d-block small text-uppercase fw-bold">TOTAL TAGIHAN</span>
                        <h2 class="fw-bold" style="color: #E65100;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</h2>
                        <small class="text-muted">No. Order: <span class="fw-bold text-dark">#{{ $pesanan->no_order }}</span></small>
                    </div>

                    {{-- BARU: BAGIAN RINCIAN PESANAN (Membaca Tabel Detail) --}}
                    <div class="mb-5 p-4 rounded-4" style="background-color: #fafafa; border: 1px solid #eee;">
                        <h6 class="fw-bold mb-3" style="color: #F57C00;">
                            <i class="fas fa-shopping-basket me-2"></i>Rincian Item yang Dipesan
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm align-middle mb-0">
                                <thead class="border-bottom text-secondary small">
                                    <tr>
                                        <th>PRODUK</th>
                                        <th class="text-center">HARGA / BOX</th>
                                        <th class="text-center">QTY</th>
                                        <th class="text-end">SUBTOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pesanan->detail ?? [] as $item)
                                    <tr class="border-bottom">
                                        <td class="fw-bold text-dark py-2">{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</td>
                                        <td class="text-center py-2 text-muted">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-center py-2">
                                            <span class="badge bg-white text-dark border shadow-sm">{{ $item->jumlah }} Box</span>
                                        </td>
                                        <td class="text-end fw-bold text-orange py-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Rincian item belum tersedia.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($pesanan->kode_voucher_mitra)
                                <tfoot class="border-top" style="background-color: #fffaf0;">
                                    <tr>
                                        <td colspan="3" class="text-end py-2 text-muted small pt-3">Subtotal Produk:</td>
                                        <td class="text-end py-2 text-muted small fw-bold pt-3">
                                            Rp {{ number_format($pesanan->detail->sum('subtotal'), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="py-2 text-end fw-bold text-success small pb-3">
                                            <span class="badge bg-success text-white me-1 shadow-sm">
                                                <i class="fas fa-ticket-alt"></i> {{ $pesanan->kode_voucher_mitra }}
                                            </span>
                                            Potongan Diskon:
                                        </td>
                                        <td class="py-2 text-end fw-bold text-success small pb-3">
                                            - Rp {{ number_format($pesanan->detail->sum('subtotal') - $pesanan->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        {{-- SISI KIRI: QRIS --}}
                        <div class="col-md-6 border-end text-center pe-md-4">
                            <h6 class="fw-bold mb-3 text-start" style="color: #F57C00;">
                                <i class="fas fa-mobile-alt me-2"></i>Langkah 1: Scan QRIS
                            </h6>
                            
                            <div class="p-3 bg-white border shadow-sm mb-4" style="border-radius: 20px; border-color: #FFE082 !important;">
                                <img src="{{ asset('gambar/qris.jpeg') }}" alt="QRIS KaDe Group" class="img-fluid" style="max-width: 220px; border-radius: 10px;">
                                <div class="mt-3 py-2" style="background-color: #f8f9fa; border-radius: 10px;">
                                    <strong class="d-block text-dark" style="letter-spacing: 1px;">KADE PIE SUSU LEMBANG</strong>
                                    <small class="text-muted">NMID: ID1234567890</small>
                                </div>
                            </div>

                            <div class="text-start p-3 rounded" style="background-color: #fafafa;">
                                <ul class="small text-muted ps-0 mb-0" style="list-style-type: none;">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Buka m-Banking atau E-Wallet (Dana/OVO/GoPay).</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Scan kode QR di atas.</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Simpan screenshot bukti pembayaran.</li>
                                </ul>
                            </div>
                        </div>

                        {{-- SISI KANAN: UPLOAD --}}
                        <div class="col-md-6 ps-md-5 mt-4 mt-md-0">
                            <h6 class="fw-bold mb-3" style="color: #F57C00;">
                                <i class="fas fa-cloud-upload-alt me-2"></i>Langkah 2: Konfirmasi
                            </h6>
                            
                            @if(session('success'))
                                <div class="alert alert-success border-0 shadow-sm mb-3">
                                    <i class="fas fa-check me-2"></i>{{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ url('/upload-bukti-mitra/'.$pesanan->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary">Upload Bukti Transfer (Format Gambar)</label>
                                    <input type="file" name="bukti_transfer" class="form-control border-warning py-2" style="border-radius: 10px; background-color: #FFFDE7;" required>
                                </div>

                                <button type="submit" class="btn w-100 fw-bold text-white shadow py-3 mb-3" style="background-color: #FF9800; border-radius: 15px; transition: 0.3s;">
                                    <i class="fas fa-paper-plane me-2"></i> KIRIM KONFIRMASI BAYAR
                                </button>
                                
                                <a href="{{ url('/riwayat-mitra') }}" class="btn btn-outline-secondary w-100 py-2 border-0 small" style="border-radius: 15px;">
                                    <i class="fas fa-history me-1"></i> Cek Status di Riwayat Pesanan
                                </a>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- BANTUAN WHATSAPP --}}
                <div class="mt-4 text-center p-3" style="background-color: #fcfcfc; border-radius: 15px; border: 1px solid #eee;">
                    <p class="text-muted small mb-2">Butuh bantuan terkait pembayaran atau pesanan?</p>
                    <a href="https://wa.me/6285781426832?text=Halo%20Admin%20KaDe%20Group,%20saya%20ingin%20konfirmasi%20pesanan%20mitra%20dengan%20nomor%20order%20{{ $pesanan->no_order }}" 
                    target="_blank" 
                    class="btn d-inline-flex align-items-center shadow-sm" 
                    style="background-color: #25D366; color: white; border-radius: 50px; padding: 10px 25px; font-weight: bold; transition: 0.3s;">
                        <i class="fab fa-whatsapp me-2" style="font-size: 24px;"></i>
                        Hubungi Admin Via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-orange { color: #fd7e14 !important; }
    .btn:hover {
        transform: scale(1.02);
    }
    .btn[style*="background-color: #25D366"]:hover {
        background-color: #128C7E !important;
        color: white !important;
    }
    .btn[style*="background-color: #FF9800"]:hover {
        background-color: #E65100 !important;
        color: white !important;
    }
    .form-control:focus {
        border-color: #FF9800;
        box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
    }
</style>
@endsection