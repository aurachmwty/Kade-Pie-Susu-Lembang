@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Edit Antrean Pesanan</h4>
        <div class="d-flex gap-2 align-items-center">
            <small class="text-muted me-2" id="refresh-timer">Update otomatis: 60s</small>
            <button onclick="window.location.reload()" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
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
                        <th>ID Order</th>
                        <th>Tanggal</th>
                        <th>Retail & Alamat</th>
                        <th>Rincian Item</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Update Status</th>
                        <th>Notifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semua_pesanan as $p)
                    <tr>
                        <td class="text-center fw-bold text-primary">#{{ $p->no_order }}</td>
                        
                        <td class="text-center">
                            <small class="fw-bold d-block">{{ date('d/m/y', strtotime($p->created_at)) }}</small>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ date('H:i', strtotime($p->created_at)) }} WIB</small>
                        </td>

                        <td>
                            <div class="fw-bold text-dark">{{ $p->nama ?? $p->nama_pemilik ?? 'Tanpa Nama' }}</div>
                            <small class="text-muted d-block text-wrap" style="max-width: 150px;">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $p->alamat ?? 'Alamat belum diisi' }}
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
                                    <img src="{{ asset('gambar/bukti/' . $p->bukti_transfer) }}" width="45" class="rounded shadow-sm border img-thumbnail">
                                </a>
                            @else
                                <span class="badge bg-light text-muted border small">Kosong</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill px-3 py-2 
                                @if($p->status == 'Siap Kirim') bg-primary 
                                @elseif($p->status == 'Selesai') bg-success 
                                @elseif($p->status == 'Konfirmasi') bg-info text-white
                                @elseif($p->status == 'Dibatalkan') bg-danger text-white
                                @else bg-secondary @endif">
                                {{ $p->status }}
                            </span>
                        </td>

                        <td>
                            <form action="{{ route('admin.update.status', $p->id) }}" method="POST" class="d-flex gap-1 align-items-center justify-content-center">
                                @csrf
                                <select name="status" class="form-select form-select-sm border-warning fw-bold" style="width: 130px; height: 38px;">
                                    <option value="Menunggu Pembayaran" {{ $p->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="Konfirmasi" {{ $p->status == 'Konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                                    <option value="Siap Kirim" {{ $p->status == 'Siap Kirim' ? 'selected' : '' }}>Kirim</option>
                                    <option value="Selesai" {{ $p->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ $p->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                                <button type="submit" class="btn btn-warning text-white btn-save shadow-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="fas fa-save"></i>
                                </button>
                            </form>
                        </td>

                        <td class="text-center">
                            @php
                                $nomor = preg_replace('/[^0-9]/', '', $p->whatsapp ?? '');
                                if (substr($nomor, 0, 1) === '0') { $nomor = '62' . substr($nomor, 1); }
                                $msg = "Halo " . ($p->nama ?? $p->nama_pemilik ?? 'Pelanggan') . ", pesanan #" . $p->no_order . " statusnya: " . $p->status;
                                $wa_link = "https://wa.me/" . $nomor . "?text=" . urlencode($msg);
                            @endphp
                            @if($p->whatsapp)
                                <a href="{{ $wa_link }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada pesanan retail.</td></tr>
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
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-shopping-cart me-2"></i> Detail Order #{{ $p->no_order }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Harga Satuan</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Melakukan looping dari relasi tabel pesanan_detail --}}
                                @forelse($p->detail ?? [] as $item)
                                <tr>
                                    <td>{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->jumlah }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Data item belum dimasukkan ke detail.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                {{-- CEK JIKA PELANGGAN/MITRA MENGGUNAKAN VOUCHER --}}
                                @if($p->kode_voucher)
                                    <tr>
                                        <td colspan="3" class="text-end text-muted small fw-normal pt-3">Subtotal Produk:</td>
                                        <td class="text-end text-muted small fw-normal pt-3">
                                            Rp {{ number_format($p->detail->sum('subtotal'), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end text-success small pb-2">
                                            <span class="badge bg-success text-white shadow-sm me-1">
                                                <i class="fas fa-ticket-alt"></i> {{ $p->kode_voucher }}
                                            </span>
                                            Potongan Diskon:
                                        </td>
                                        <td class="text-end text-success small pb-2">
                                            - Rp {{ number_format($p->detail->sum('subtotal') - $p->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr class="border-top border-secondary">
                                        <td colspan="3" class="text-end pt-2">TOTAL PEMBAYARAN:</td>
                                        <td class="text-end text-primary fs-6 pt-2">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                    </tr>
                                @else
                                    {{-- TAMPILAN NORMAL JIKA TIDAK ADA VOUCHER --}}
                                    <tr>
                                        <td colspan="3" class="text-end pt-3">TOTAL PEMBAYARAN:</td>
                                        <td class="text-end text-primary fs-6 pt-3">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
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
                    <img src="{{ asset('gambar/bukti/' . $p->bukti_transfer) }}" class="img-fluid rounded-bottom">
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