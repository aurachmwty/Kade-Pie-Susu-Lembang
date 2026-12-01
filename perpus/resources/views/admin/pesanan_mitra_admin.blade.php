@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0"><i class="fas fa-truck-loading me-2 text-warning"></i> Edit Antrean Mitra</h4>
        <div class="d-flex gap-2 align-items-center">
            <small class="text-muted me-2" id="refresh-timer">Update otomatis: 60s</small>
            <a href="{{ url()->current() }}" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm">
                <i class="fas fa-sync-alt me-1"></i> Refresh Data
            </a>
            <span class="badge bg-primary px-3 py-2">Total: {{ $semua_pesanan->count() }} Pesanan</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" id="auto-alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No. Order</th>
                        <th>Tanggal</th>
                        <th>Mitra & Alamat</th>
                        <th>Rincian Item</th>
                        <th>Bukti Bayar</th>
                        <th>Status</th>
                        <th>Update Status</th>
                        <th>Notifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semua_pesanan as $p)
                    <tr>
                        <td class="fw-bold text-primary text-center">#{{ $p->no_order }}</td>

                        <td class="text-center">
                            <small class="fw-bold d-block text-dark">{{ date('d/m/y', strtotime($p->created_at)) }}</small>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ date('H:i', strtotime($p->created_at)) }} WIB</small>
                        </td>

                        <td>
                            <div class="fw-bold text-dark">{{ $p->nama_pemilik }}</div>
                            <small class="text-muted d-block text-wrap" style="max-width: 180px;" title="{{ $p->alamat }}">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $p->alamat ?? 'Alamat belum diatur' }}
                            </small>
                        </td>

                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info text-white shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id }}">
                                <i class="fas fa-list me-1"></i> Detail
                            </button>
                        </td>
                        
                        <td class="text-center">
                            @if($p->bukti_transfer)
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $p->id }}">
                                    <img src="{{ asset('gambar/bukti/' . $p->bukti_transfer) }}" width="45" class="rounded shadow-sm border img-thumbnail" alt="Bukti Transfer">
                                </a>
                            @else
                                <span class="badge bg-light text-muted border small">Belum Upload</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill px-3 py-2 
                                @if($p->status == 'Siap Kirim') bg-primary 
                                @elseif($p->status == 'Selesai') bg-success 
                                @elseif($p->status == 'Sedang Dimasak') bg-warning text-dark 
                                @elseif($p->status == 'Konfirmasi') bg-info text-white
                                @elseif($p->status == 'Dibatalkan') bg-danger text-white
                                @else bg-secondary @endif">
                                {{ $p->status }}
                            </span>
                        </td>

                        <td>
                            <form action="{{ route('update-status-mitra', $p->id) }}" method="POST" class="d-flex gap-1 justify-content-center">
                                @csrf
                                <select name="status" class="form-select form-select-sm border-warning fw-bold" style="width: 130px; height: 38px;">
                                    <option value="Menunggu Pembayaran" @if($p->status == 'Menunggu Pembayaran') selected @endif>Belum Bayar</option>
                                    <option value="Konfirmasi" @if($p->status == 'Konfirmasi') selected @endif>Konfirmasi</option>
                                    <option value="Sedang Dimasak" @if($p->status == 'Sedang Dimasak') selected @endif>Masak</option>
                                    <option value="Siap Kirim" @if($p->status == 'Siap Kirim') selected @endif>Kirim</option>
                                    <option value="Selesai" @if($p->status == 'Selesai') selected @endif>Selesai</option>
                                    <option value="Dibatalkan" @if($p->status == 'Dibatalkan') selected @endif>Dibatalkan</option>
                                </select>
                                <button type="submit" class="btn btn-warning text-white shadow-sm btn-save d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="fas fa-save"></i>
                                </button>
                            </form>
                        </td>

                        <td class="text-center text-nowrap">
                            @php
                                $nomor = preg_replace('/[^0-9]/', '', $p->whatsapp);
                                if (substr($nomor, 0, 1) === '0') { $nomor = '62' . substr($nomor, 1); }
                                $pesan = "Halo " . $p->nama_pemilik . ", pesanan grosir #" . $p->no_order . " statusnya: " . $p->status;
                                $link_wa = "https://wa.me/" . $nomor . "?text=" . urlencode($pesan);
                            @endphp
                            @if($p->whatsapp)
                                <a href="{{ $link_wa }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                    <i class="fab fa-whatsapp me-1"></i> Kabari
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Tidak ada pesanan mitra saat ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- KUMPULAN MODAL --}}
@foreach($semua_pesanan as $p)
    
    {{-- 1. Modal Detail Pesanan --}}
    <div class="modal fade" id="modalDetail{{ $p->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-shopping-cart me-2"></i> Rincian Order Grosir #{{ $p->no_order }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="border-bottom">
                                <tr>
                                    <th class="text-secondary">PRODUK</th>
                                    <th class="text-center text-secondary">HARGA GROSIR</th>
                                    <th class="text-center text-secondary">QTY</th>
                                    <th class="text-end text-secondary">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Looping relasi detail pesanan --}}
                                @forelse($p->detail ?? [] as $item)
                                <tr class="border-bottom">
                                    <td class="fw-bold">{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</td>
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
                            <tfoot class="border-top bg-light">
                                {{-- CEK JIKA MITRA MENGGUNAKAN VOUCHER GROSIR --}}
                                @if($p->kode_voucher_mitra)
                                    <tr>
                                        <td colspan="3" class="text-end text-muted small fw-normal pt-3">Subtotal Produk:</td>
                                        <td class="text-end text-muted small fw-normal pt-3">
                                            Rp {{ number_format($p->detail->sum('subtotal'), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end text-success small pb-2">
                                            <span class="badge bg-success text-white shadow-sm me-1">
                                                <i class="fas fa-ticket-alt"></i> {{ $p->kode_voucher_mitra }}
                                            </span>
                                            Potongan Diskon:
                                        </td>
                                        <td class="text-end text-success small pb-2">
                                            - Rp {{ number_format($p->detail->sum('subtotal') - $p->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr class="border-top border-secondary">
                                        <td colspan="3" class="text-end fw-bold text-dark pt-2">TOTAL KESELURUHAN:</td>
                                        <td class="text-end fw-bold text-success fs-5 pt-2">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                    </tr>
                                @else
                                    {{-- TAMPILAN NORMAL JIKA TIDAK ADA VOUCHER --}}
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold text-dark pt-3">TOTAL KESELURUHAN:</td>
                                        <td class="text-end fw-bold text-success fs-5 pt-3">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                    </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Modal Bukti Transfer --}}
    @if($p->bukti_transfer)
    <div class="modal fade" id="modalBukti{{ $p->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white border-0 py-2">
                    <h6 class="modal-title">Bukti Transfer #{{ $p->no_order }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-0">
                    <img src="{{ asset('gambar/bukti/' . $p->bukti_transfer) }}" class="img-fluid rounded-bottom" alt="Bukti Transfer">
                </div>
            </div>
        </div>
    </div>
    @endif

@endforeach

<script>
    let timeLeft = 60;
    setInterval(function() {
        timeLeft--;
        if (timeLeft <= 0) { window.location.reload(); }
        document.getElementById('refresh-timer').innerText = "Update otomatis: " + timeLeft + "s";
    }, 1000);

    setTimeout(function() {
        let alert = document.getElementById('auto-alert');
        if(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 3000);

    document.querySelectorAll('.btn-save').forEach(button => {
        button.addEventListener('click', function() {
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        });
    });
</script>
@endsection