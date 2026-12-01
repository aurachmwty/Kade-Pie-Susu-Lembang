@extends('pelanggan.dashboard')
@section('konten_dashboard')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-orange mb-1">Feedback Retail</h4>
            <p class="text-muted small">Suara kamu sangat berharga untuk kemajuan Kade Pie Susu</p>

            {{-- Info pesanan yang sedang diulas --}}
            <div class="mt-3 p-2 bg-light rounded-3 d-inline-block px-4">
                <small class="text-muted d-block">Ulasan untuk pesanan</small>
                <span class="fw-bold text-dark">#{{ $pesanan->no_order }}</span>
            </div>
        </div>

        <form action="{{ route('pelanggan.simpan.feedback') }}" method="POST">
            @csrf

            {{-- Kunci utama: ID pesanan yang sedang diulas --}}
            <input type="hidden" name="pesanan_id" value="{{ $pesanan->id }}">
            <input type="hidden" name="nama" value="{{ session('nama') }}">

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="mb-4 text-center">
                        <label class="form-label d-block fw-bold mb-3">Bagaimana pengalaman belanja kamu?</label>
                        <div class="rating-stars text-warning fs-2">
                            <input type="radio" name="rating" id="star5" value="5" class="d-none" required><label for="star5" class="fas fa-star pointer"></label>
                            <input type="radio" name="rating" id="star4" value="4" class="d-none"><label for="star4" class="fas fa-star pointer"></label>
                            <input type="radio" name="rating" id="star3" value="3" class="d-none"><label for="star3" class="fas fa-star pointer"></label>
                            <input type="radio" name="rating" id="star2" value="2" class="d-none"><label for="star2" class="fas fa-star pointer"></label>
                            <input type="radio" name="rating" id="star1" value="1" class="d-none"><label for="star1" class="fas fa-star pointer"></label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">SUBJEK / TOPIK</label>
                        <input type="text" name="subjek" class="form-control bg-light border-0 py-2" placeholder="Contoh: Kualitas Produk / Pelayanan" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">PESAN ANDA</label>
                        <textarea name="pesan" class="form-control bg-light border-0" rows="5" placeholder="Tuliskan ulasan kamu di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 py-3 text-white fw-bold shadow">
                        <i class="fas fa-paper-plane me-2"></i> KIRIM FEEDBACK
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
    .rating-stars { display: flex; flex-direction: row-reverse; justify-content: center; }
    .rating-stars label { cursor: pointer; padding: 0 5px; transition: 0.2s; color: #ddd; }
    .rating-stars input:checked ~ label,
    .rating-stars label:hover,
    .rating-stars label:hover ~ label { color: #f39c12; }
    .pointer { cursor: pointer; }
    .text-orange { color: #e67e22; }
</style>
@endsection