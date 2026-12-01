@extends('pelanggan.dashboard')

@section('konten_dashboard')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6"> 
            <div class="card border-0 shadow-lg p-4 text-center" style="border-radius: 25px;">
                
                <div class="mb-4">
                    <h5 class="text-muted mb-1">Total Pembayaran</h5>
                    <h1 class="fw-bold text-orange">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</h1>
                    <span class="badge bg-dark px-3 py-2">ID ORDER: {{ $pesanan->no_order }}</span>
                </div>

                {{-- 2. Bagian Rincian Item yang Dibeli --}}
                <div class="bg-light p-3 rounded-4 mb-4 text-start border shadow-sm">
                    <h6 class="fw-bold mb-2 small border-bottom pb-2"><i class="fas fa-shopping-basket me-2"></i> RINCIAN PESANAN</h6>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                @forelse($pesanan->detail ?? [] as $item)
                                <tr class="border-bottom">
                                    <td class="py-2">
                                        <span class="fw-bold d-block text-dark">{{ $item->produk->nama_produk ?? 'Produk Tidak Ditemukan' }}</span>
                                        <small class="text-muted">{{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
                                    </td>
                                    <td class="text-end fw-bold align-middle text-orange py-2">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td class="text-center text-muted py-2" colspan="2">Rincian item belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($pesanan->kode_voucher)
                            <tfoot class="border-top">
                                <tr>
                                    <td class="py-2 text-end text-muted small">Subtotal Produk:</td>
                                    <td class="py-2 text-end text-muted small">
                                        Rp {{ number_format($pesanan->detail->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-end fw-bold text-success small">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle me-1">
                                            <i class="fas fa-ticket-alt"></i> {{ $pesanan->kode_voucher }}
                                        </span>
                                        Potongan:
                                    </td>
                                    <td class="py-1 text-end fw-bold text-success small">
                                        - Rp {{ number_format($pesanan->detail->sum('subtotal') - $pesanan->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>

                {{-- 3. Bagian Pembayaran QRIS & Instruksi --}}
                <div class="bg-light p-3 rounded-4 mb-4 border shadow-sm">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-qrcode me-2"></i> SCAN UNTUK MEMBAYAR</h6>
                    
                    {{-- Gambar QRIS --}}
                    <img src="{{ asset('gambar/qris.jpeg') }}" class="img-fluid rounded-3 mb-3 shadow" style="max-width: 250px;" alt="QRIS Kade Cake Shop">
                    
                    {{-- Instruksi List Pembayaran (Sesuai Foto) --}}
                    <div class="text-start mt-3 px-3">
                        <ul class="list-unstyled mb-0" style="color: #495057;">
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success mt-1 me-2" style="font-size: 1.1rem;"></i>
                                <span>Buka m-Banking atau E-Wallet (Dana/OVO/GoPay).</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success mt-1 me-2" style="font-size: 1.1rem;"></i>
                                <span>Scan kode QR di atas.</span>
                            </li>
                            <li class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-success mt-1 me-2" style="font-size: 1.1rem;"></i>
                                <span>Simpan screenshot bukti pembayaran.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="upload-section border-top pt-4 text-start">
                    <h6 class="fw-bold mb-3 small"><i class="fas fa-upload me-2"></i> UPLOAD BUKTI SCAN</h6>
                    
                    @if(!$pesanan->bukti_transfer)
                        <form action="{{ route('upload.bukti', $pesanan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <input type="file" name="bukti_transfer" class="form-control form-control-sm" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold text-white shadow-sm">
                                KIRIM KONFIRMASI PEMBAYARAN
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success text-center py-2">
                            <i class="fas fa-check-circle me-1"></i> Bukti sudah terkirim!
                        </div>

                        <a href="{{ url('/riwayat-pesanan') }}" class="btn btn-primary w-100 fw-bold py-2 shadow-sm" style="border-radius: 10px;">
                            <i class="fas fa-list-alt me-2"></i> CEK STATUS PESANAN (RIWAYAT)
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection