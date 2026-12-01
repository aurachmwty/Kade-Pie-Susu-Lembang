@extends('mitra.dashboard_mitra')

@section('konten_mitra')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-orange mb-0"><i class="fas fa-bullhorn me-2"></i> Lapor Sisa Stok (Retur)</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Form Lapor Stok --}}
    <form action="{{ url('/simpan-laporan-stok') }}" method="POST" id="formLapor">
        @csrf
        <div class="row">
            {{-- KOLOM KIRI: INPUT STOK DINAMIS --}}
            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                    <h5 class="fw-bold mb-3"><i class="fas fa-edit text-warning me-2"></i> Masukkan Sisa Stok</h5>
                    
                    {{-- Looping Dinamis dari Database Produk --}}
                    @forelse($produk_mitra ?? [] as $p)
                        @php /** @var object $p */ @endphp
                        
                        @if($p && isset($p->nama_produk) && isset($p->id))
                        <div class="mb-3">
                            <label class="form-label small fw-bold">{{ $p->nama_produk }} (Dus)</label>
                            {{-- Name diubah menjadi array dinamis: sisa_stok[ID] --}}
                            <input type="number" name="sisa_stok[{{ $p->id }}]" class="form-control border-warning input-stok" value="0" min="0">
                        </div>
                        @endif
                    @empty
                        <div class="alert alert-secondary small text-center mb-0 border-0">
                            <i class="fas fa-info-circle me-1"></i> Katalog produk belum tersedia.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- KOLOM KANAN: CATATAN & KONFIRMASI --}}
            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 15px; border-left: 5px solid #e67e22 !important;">
                    <h5 class="fw-bold mb-1 text-orange">Konfirmasi Pengambilan</h5>
                    <p class="small text-muted mb-3">Data sisa stok akan tersimpan di sistem. Admin akan segera menghubungi Anda untuk jadwal penjemputan.</p>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan Tambahan untuk Admin:</label>
                        <textarea name="catatan" class="form-control border-warning" rows="4" placeholder="Contoh: Stok sudah dipacking..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100 text-white fw-bold py-3 shadow-sm">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Laporan Stok
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- SKRIP PERINGATAN (JS TETAP BEKERJA SINKRON DENGAN INPUT DINAMIS) --}}
<script>
    document.getElementById('formLapor').addEventListener('submit', function(e) {
        // 1. Ambil semua elemen input yang punya class 'input-stok'
        let inputs = document.querySelectorAll('.input-stok');
        let totalInput = 0;

        // 2. Jumlahkan semua nilai yang diinput mitra
        inputs.forEach(function(item) {
            totalInput += parseInt(item.value) || 0;
        });

        // 3. Cek apakah hasilnya Nol (semuanya kosong/nol)
        if (totalInput <= 0) {
            // Hentikan proses kirim form
            e.preventDefault(); 
            
            // Tampilkan peringatan
            alert("Mohon isi minimal satu varian stok yang tersisa sebelum mengirim laporan.");
        }
    });
</script>

<style>
    .text-orange { color: #e67e22; }
    .btn-warning { background-color: #e67e22; border: none; transition: 0.3s; }
    .btn-warning:hover { background-color: #d35400; transform: translateY(-2px); }
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(230, 126, 34, 0.25);
        border-color: #e67e22;
    }
</style>
@endsection