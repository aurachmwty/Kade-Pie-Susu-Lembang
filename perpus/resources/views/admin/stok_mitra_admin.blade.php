@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0"><i class="fas fa-warehouse me-2 text-warning"></i> Manajemen Stok & Retur Mitra</h4>
        <div class="d-flex gap-2 align-items-center">
            <small class="text-muted me-2" id="refresh-timer">Update otomatis: 60s</small>
            <button onclick="window.location.reload()" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm">
                <i class="fas fa-sync-alt me-1"></i> Refresh Data
            </button>
        </div>
    </div>

    {{-- Ringkasan Stok Cepat --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-danger text-white rounded-4">
                <small class="opacity-75">Total Laporan Sisa Stok</small>
                <h3 class="fw-bold mb-0">{{ isset($laporan_stok) ? $laporan_stok->count() : 0 }} <small class="fs-6">Mitra Melapor</small></h3>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr class="text-uppercase text-center" style="font-size: 0.75rem; letter-spacing: 1px;">
                        <th class="text-start">Informasi Mitra</th>
                        <th>Rincian Sisa Stok (Dus)</th>
                        <th>Catatan</th> {{-- Kolom Catatan Ditambahkan --}}
                        <th>Total Unit</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($laporan_stok))
                        @forelse($laporan_stok as $l)
                        <tr>
                            {{-- Nama Toko & Lokasi --}}
                            <td>
                                <div class="fw-bold text-dark">{{ $l->nama_toko }}</div>
                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $l->lokasi }}</small>
                            </td>

                            {{-- Rincian Semua Varian --}}
                            <td>
                                <div class="d-flex flex-wrap gap-1 justify-content-center" style="max-width: 250px; margin: 0 auto;">
                                    @forelse($l->detail as $item)
                                        @if($item->jumlah > 0)
                                            <span class="badge bg-light text-dark border">
                                                {{ $item->produk->nama_produk ?? 'Produk Dihapus' }}: <strong class="text-danger">{{ $item->jumlah }}</strong>
                                            </span>
                                        @endif
                                    @empty
                                        <span class="small text-muted">-</span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- Kolom Catatan --}}
                            <td class="text-center">
                                @if($l->catatan)
                                    <small class="text-muted text-wrap d-block mx-auto" style="max-width: 200px; font-style: italic;">
                                        "{{ $l->catatan }}"
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Hitung Total --}}
                            <td class="text-center fw-bold text-danger">
                                {{ $l->detail->sum('jumlah') }} Dus
                            </td>

                            {{-- Status Badge --}}
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-2 
                                    @if($l->status == 'Selesai Diambil') bg-success @else bg-warning text-dark @endif">
                                    {{ $l->status }}
                                </span>
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="https://wa.me/{{ $l->whatsapp }}?text={{ urlencode('Halo '.$l->nama_toko.', laporan sisa stok sudah kami terima. Segera dijadwalkan pengambilan.') }}" 
                                       target="_blank" class="btn btn-sm btn-success">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>

                                    @if($l->status != 'Selesai Diambil')
                                    <form action="{{ route('admin.konfirmasi.stok', $l->id) }}" method="POST" onsubmit="return confirm('Tandai stok ini sudah selesai diambil?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada laporan sisa stok masuk.</td>
                        </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let timeLeft = 60;
    setInterval(function() {
        timeLeft--;
        if (timeLeft <= 0) { window.location.reload(); }
        const timerEl = document.getElementById('refresh-timer');
        if(timerEl) timerEl.innerText = "Update otomatis: " + timeLeft + "s";
    }, 1000);
</script>

<style>
    .rounded-4 { border-radius: 12px !important; }
    .badge { font-weight: 500; }
    .btn-group form { display: inline; }
</style>
@endsection