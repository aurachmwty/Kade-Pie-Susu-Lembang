@extends('pelanggan.dashboard')

@section('konten_dashboard')
<div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0"><i class="fas fa-history me-2"></i> Riwayat Pesanan Kamu</h4>
        <div class="d-flex gap-2 align-items-center">
        <small class="text-muted me-2" id="refresh-timer">Update otomatis: 60s</small>
        <button class="btn btn-outline-warning btn-sm" onclick="window.location.reload()">
            <i class="fas fa-sync-alt"></i> Refresh Data
        </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="border-0">No. Order</th>
                    <th class="border-0 text-center">Rincian Item</th> {{-- Kolom Produk Diubah --}}
                    <th class="border-0">Tanggal</th>
                    <th class="border-0">Tujuan & Pick Up</th>
                    <th class="border-0 text-center">Status</th>
                    {{-- Kolom Total Dihapus --}}
                </tr>
            </thead>
            <tbody> 
                @forelse($riwayat as $r)
                <tr>
                    <td><span class="fw-bold">#{{ $r->no_order }}</span></td>
                    
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm" onclick="RincianPesanan('{{ $r->id }}')">
                            <i class="fas fa-list me-1"></i> Lihat Detail
                        </button>
                    </td>

                    <td>
                        <small class="text-dark fw-semibold">
                            {{ date('d M Y', strtotime($r->created_at)) }}
                        </small>
                        <br>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            {{ date('H:i', strtotime($r->created_at)) }} WIB
                        </small>
                    </td>
                    
                    <td>
                        <div style="max-width: 200px;">
                            <small class="d-block mb-1 text-dark text-wrap">
                                <i class="fas fa-map-marker-alt text-danger"></i> {{ $r->alamat ?? 'Alamat belum diisi' }}
                            </small>
                            
                            @if($r->status == 'Siap Kirim')
                                <a href="https://wa.me/6285781426832?text={{ urlencode('Halo Admin KaDe, pesanan saya #'.$r->no_order.' sudah Siap Kirim. Mohon info pick up.') }}" target="_blank" class="btn btn-sm btn-success rounded-pill p-1 px-2" style="font-size: 0.7rem;">
                                    <i class="fab fa-whatsapp"></i> Chat Pick Up GoSend
                                </a>
                            @endif
                        </div>
                    </td>

                   <td class="text-center">
                        @if($r->status == 'Menunggu Pembayaran')
                            <div class="d-grid gap-1">
                                <span class="badge bg-secondary mb-1">Menunggu Pembayaran</span>
                                <a href="{{ route('halaman.bayar', $r->id) }}" class="btn btn-sm btn-danger fw-bold py-1 shadow-sm">
                                    <i class="fas fa-money-bill-wave"></i> BAYAR SEKARANG
                                </a>
                            </div>
                        @elseif($r->status == 'Selesai')
                            <div class="d-flex flex-column align-items-center gap-2">
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i> Selesai
                                </span>
                    
                                @if($r->feedback)
                                    <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                                        <i class="fas fa-check me-1"></i> Sudah Diulas
                                    </span>
                                @else
                                    <a href="{{ route('feedback.form', $r->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold">
                                        <i class="fas fa-star me-1"></i> Isi Ulasan
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="badge 
                                @if($r->status == 'Konfirmasi') bg-info text-white
                                @elseif($r->status == 'Siap Kirim') bg-primary
                                @else bg-dark @endif">
                                {{ $r->status }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-shopping-basket fa-3x mb-3 d-block"></i>
                        Belum ada riwayat pesanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- KUMPULAN MODAL DETAIL UNTUK PELANGGAN --}}
@foreach($riwayat as $r)
<div class="modal fade" id="modalDetailPelanggan{{ $r->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-warning text-white border-0 py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-receipt me-2"></i> Rincian Pesanan #{{ $r->no_order }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="border-bottom">
                            <tr>
                                <th class="text-secondary">PRODUK</th>
                                <th class="text-center text-secondary">HARGA</th>
                                <th class="text-center text-secondary">QTY</th>
                                <th class="text-end text-secondary">SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($r->detail ?? [] as $item)
                            <tr class="border-bottom">
                                <td class="fw-bold">{{ $item->produk->nama_produk ?? 'Produk Tidak Ditemukan' }}</td>
                                <td class="text-center">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-center"><span class="badge bg-light text-dark border">{{ $item->jumlah }}</span></td>
                                <td class="text-end fw-bold text-orange">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Rincian produk belum tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-top">
                            {{-- CEK JIKA PELANGGAN MENGGUNAKAN VOUCHER --}}
                            @if($r->kode_voucher)
                                <tr>
                                    <td colspan="3" class="text-end text-muted small pt-3">Subtotal Produk:</td>
                                    <td class="text-end text-muted small pt-3">
                                        Rp {{ number_format($r->detail->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-success small py-1">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle me-1">
                                            <i class="fas fa-ticket-alt"></i> {{ $r->kode_voucher }}
                                        </span>
                                        Potongan Diskon:
                                    </td>
                                    <td class="text-end fw-bold text-success small py-1">
                                        - Rp {{ number_format($r->detail->sum('subtotal') - $r->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-dark pt-2">TOTAL PEMBAYARAN:</td>
                                    <td class="text-end fw-bold text-success fs-5 pt-2">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                                </tr>
                            @else
                                {{-- TAMPILAN NORMAL JIKA TIDAK ADA VOUCHER --}}
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-dark pt-3">TOTAL PEMBAYARAN:</td>
                                    <td class="text-end fw-bold text-success fs-5 pt-3">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach


<script>
    // 1. Fungsi rincian pesanan
    function RincianPesanan(idPesanan) {
        let idModal = 'modalDetailPelanggan' + idPesanan;
        let elemenModal = document.getElementById(idModal);
        
        if (elemenModal) {
            // Memanggil fitur modal Bootstrap secara manual
            let modalInstance = new bootstrap.Modal(elemenModal);
            modalInstance.show();
        } else {
            alert('Gagal memuat rincian pesanan. ID tidak ditemukan.');
        }
    }

    // 2. Fungsi Auto Refresh (Bawaan kodinganmu)
    let timeLeft = 60;
    setInterval(function() {
        timeLeft--;
        if (timeLeft <= 0) { window.location.reload(); }
        let timerText = document.getElementById('refresh-timer');
        if (timerText) { timerText.innerText = "Update otomatis: " + timeLeft + "s"; }
    }, 1000);

    // 3. Fungsi Auto Close Alert (Bawaan kodinganmu)
    setTimeout(function() {
        let alertObj = document.getElementById('auto-alert');
        if(alertObj) {
            let bsAlert = new bootstrap.Alert(alertObj);
            bsAlert.close();
        }
    }, 3000);
</script>
@endsection