@extends('admin.index_admin')

@section('konten_admin')
<div class="container-fluid">
    {{-- HEADER DENGAN TOMBOL REFRESH --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <h4 class="fw-bold mb-0 text-dark">
                <i class="fas fa-comments text-primary me-2"></i> Feedback & Ulasan Pelanggan
            </h4>
            <button onclick="refreshPage()" class="btn btn-sm btn-light ms-3 border shadow-sm rounded-circle" title="Refresh Data">
                <i class="fas fa-sync-alt text-muted" id="refresh-icon"></i>
            </button>
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2" style="font-size: 0.9rem;">
            {{ $feedback->count() }} Masukan
        </span>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: DAFTAR FEEDBACK (CARD LIST) --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4">Daftar Suara Pelanggan</h5>
                
                @forelse($feedback as $fp)
                <div class="mb-4 p-3 bg-white border rounded-4 position-relative shadow-sm" style="border-left: 5px solid #0d6efd !important; border-radius: 15px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                {{ $fp->nama_pelanggan }}
                                @if($fp->no_order)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size: 0.7rem; font-weight: 600;">
                                        #{{ $fp->no_order }}
                                    </span>
                                @endif
                            </h6>
                            <p class="small text-muted mb-2">
                                {{ \Carbon\Carbon::parse($fp->created_at)->format('d M Y | H:i') }}
                            </p>
                        </div>
                        {{-- RATING BINTANG --}}
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa{{ $i <= $fp->rating ? 's' : 'r' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>

                    <div class="mt-1">
                        <span class="badge bg-light text-primary border px-2 py-1 mb-2 fw-normal" style="font-size: 0.75rem;">
                            {{ $fp->subjek }}
                        </span>
                        <p class="mb-0 text-secondary italic" style="font-style: italic;">
                            "{{ $fp->pesan }}"
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada feedback masuk hari ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM KANAN: STATISTIK & AKSI --}}
        <div class="col-md-4">
            {{-- Card Total Feedback --}}
            <div class="card border-0 shadow-sm p-4 text-white mb-4" 
                 style="border-radius: 20px; background: linear-gradient(45deg, #4e73df, #224abe);">
                <h6 class="fw-bold opacity-75">Total Feedback</h6>
                <h1 class="fw-bold mb-1" style="font-size: 3.5rem;">{{ $feedback->count() }}</h1>
            </div>
        </div>
    </div>
</div>

<script>
    function refreshPage() {
        const icon = document.getElementById('refresh-icon');
        icon.classList.add('fa-spin');
        setTimeout(() => { window.location.reload(); }, 500);
    }
    // Auto refresh 60 detik
    setInterval(function() { window.location.reload(); }, 60000); 
</script>

<style>
    .rounded-4 { border-radius: 15px !important; }
    .bg-light { background-color: #f8f9fa !important; }
    .italic { font-family: 'Georgia', serif; }
    
    /* Animasi Putar Icon */
    .fa-spin { animation: fa-spin 1s infinite linear; }
    @keyframes fa-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(359deg); }
    }
</style>
@endsection