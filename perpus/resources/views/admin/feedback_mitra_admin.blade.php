@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
        <h5 class="fw-bold mb-0"><i class="fas fa-comments text-primary me-2"></i> Feedback & Ulasan Mitra</h5>
            <button onclick="refreshPage()" class="btn btn-sm btn-light ms-3 border shadow-sm rounded-circle" title="Refresh Data">
                <i class="fas fa-sync-alt text-muted" id="refresh-icon"></i>
            </button>
        </div>
        <span class="badge bg-primary rounded-pill">{{ $feedback_mitra->count() }} Masukan</span>
    </div>

    <div class="row">
        {{-- SISI KIRI: DAFTAR FEEDBACK --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Daftar Suara Mitra</h6>
                
                @forelse($feedback_mitra as $f)
                <div class="mb-3 p-3 bg-light rounded border-start border-primary border-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">
                                {{ $f->nama_toko }}
                                @if($f->no_order)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size: 0.7rem; font-weight: 600;">
                                        #{{ $f->no_order }}
                                    </span>
                                @endif
                            </h6>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($f->created_at)->format('d M Y | H:i') }}</small>
                        </div>
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa{{ $i <= $f->rating ? 's' : 'r' }} fa-star fa-xs"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="mt-2">
                        <span class="badge bg-white text-primary border mb-2">{{ $f->subjek }}</span>
                        <p class="mb-0 text-secondary" style="font-size: 0.9rem;">
                            "{{ $f->pesan }}"
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada feedback yang masuk dari mitra.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- SISI KANAN: RINGKASAN STATISTIK (OPSIONAL) --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-white mb-3" style="border-radius: 15px; background: linear-gradient(45deg, #4e73df, #224abe);">
                <h6 class="fw-bold">Total Feedback</h6>
                <h2 class="fw-bold mb-0">{{ $feedback_mitra->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk refresh manual saat tombol diklik
    function refreshPage() {
        const icon = document.getElementById('refresh-icon');
        icon.classList.add('fa-spin');
        
        setTimeout(() => {
            window.location.reload();
        }, 500);
    }

    // FUNGSI REFRESH OTOMATIS SETIAP 60 DETIK
    // 60000 milidetik = 60 detik
    setInterval(function() {
        window.location.reload();
    }, 60000); 
</script>
<style>
    .bg-light { background-color: #f8f9fc !important; }
    .border-primary { border-color: #4e73df !important; }
    .text-primary { color: #4e73df !important; }
</style>
@endsection