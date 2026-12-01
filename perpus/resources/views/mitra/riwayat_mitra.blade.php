@extends('mitra.dashboard_mitra')

@section('konten_mitra')
<div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0"><i class="fas fa-history me-2"></i> Riwayat Pesanan Grosir</h4>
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
                <tr class="text-muted small text-uppercase">
                    <th>No. Order</th>
                    <th class="text-center">Rincian Item</th>
                    <th>Tanggal</th>
                    <th>Tujuan</th>
                    <th>Total Bayar</th>
                    <th class="text-center">Status</th>
                    <th>Bantuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td>
                        <span class="fw-bold text-primary">#{{ $r->no_order }}</span>
                    </td>

                    {{-- Tombol Pemicu Modal Detail --}}
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetailMitra{{ $r->id }}">
                            <i class="fas fa-list me-1"></i> Lihat Detail
                        </button>
                    </td>

                    <td>
                        <div class="text-dark fw-bold" style="font-size: 0.85rem;">
                            {{ date('d M Y', strtotime($r->created_at)) }}
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">
                            {{ date('H:i', strtotime($r->created_at)) }} WIB
                        </small>
                    </td>
                    
                    <td>
                        <div style="max-width: 180px;">
                            <i class="fas fa-map-marker-alt text-danger me-1 small"></i>
                            <small class="fw-semibold text-dark">
                                {{ $mitra->alamat ?? 'Alamat belum diatur' }}
                            </small>
                        </div>
                    </td>

                    <td>
                        <span class="fw-bold text-dark">
                            Rp {{ number_format($r->total, 0, ',', '.') }}
                        </span>
                    </td>

                    <td class="text-center">
                        @if($r->status == 'Menunggu Pembayaran')
                            <div class="mb-1">
                                <span class="badge bg-secondary mb-2" style="font-size: 0.7rem;">Menunggu Pembayaran</span>
                            </div>
                            <a href="{{ route('halaman.bayar.mitra', $r->id) }}" class="btn btn-xs btn-danger fw-bold py-1 px-3 shadow-sm" style="font-size: 0.75rem; border-radius: 8px;">
                                <i class="fas fa-money-bill-wave me-1"></i> BAYAR SEKARANG
                            </a>
                        @elseif($r->status == 'Selesai')
                            <div class="d-flex flex-column align-items-center gap-2">
                                <span class="badge bg-success py-2 px-3" style="font-size: 0.75rem; min-width: 120px;">
                                    <i class="fas fa-check-double me-1"></i> Selesai
                                </span>
                    
                                @if($r->feedback)
                                    <span class="badge bg-light text-muted border rounded-pill px-3 py-2" style="font-size: 0.7rem;">
                                        <i class="fas fa-check me-1"></i> Sudah Diulas
                                    </span>
                                @else
                                    <a href="{{ route('feedback.mitra.form', $r->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold" style="font-size: 0.75rem;">
                                        <i class="fas fa-star me-1"></i> Isi Ulasan
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="badge py-2 px-3 
                                @if($r->status == 'Konfirmasi') bg-info text-white
                                @elseif($r->status == 'Sedang Dimasak') bg-warning text-dark
                                @elseif($r->status == 'Siap Kirim') bg-primary
                                @else bg-dark @endif" style="font-size: 0.75rem; min-width: 120px;">
                                <i class="fas 
                                    @if($r->status == 'Siap Kirim') fa-truck
                                    @elseif($r->status == 'Sedang Dimasak') fa-fire
                                    @else fa-clock @endif me-1"></i>
                                {{ $r->status }}
                            </span>
                        @endif
                    </td>

                    <td>
                        <a href="https://wa.me/6285781426832?text=Halo Admin KaDe, saya mau tanya pesanan saya #{{ $r->no_order }}" 
                           target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3" style="font-size: 0.75rem;">
                            <i class="fab fa-whatsapp"></i> Chat Admin
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">Belum ada riwayat pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- KUMPULAN MODAL DETAIL UNTUK MITRA --}}
@foreach($riwayat as $r)
<div class="modal fade" id="modalDetailMitra{{ $r->id }}" tabindex="-1" aria-hidden="true">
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
                                <th class="text-center text-secondary">HARGA GROSIR</th>
                                <th class="text-center text-secondary">QTY (BOX)</th>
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
                            {{-- CEK JIKA MITRA MENGGUNAKAN VOUCHER GROSIR --}}
                            @if($r->kode_voucher_mitra)
                                <tr>
                                    <td colspan="3" class="text-end text-muted small pt-3">Subtotal Produk:</td>
                                    <td class="text-end text-muted small pt-3">
                                        Rp {{ number_format($r->detail->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-success small py-1">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle me-1">
                                            <i class="fas fa-ticket-alt"></i> {{ $r->kode_voucher_mitra }}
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
        let idModal = 'modalDetailMitra' + idPesanan;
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

<style>
    .text-orange { color: #fd7e14 !important; }
    .bg-orange { background-color: #fd7e14 !important; }
    .btn-outline-warning { color: #fd7e14; border-color: #fd7e14; }
    .btn-outline-warning:hover { background-color: #fd7e14; color: white; }
    .btn-xs { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
</style>
@endsection