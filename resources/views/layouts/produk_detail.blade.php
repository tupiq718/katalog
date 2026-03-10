@extends('layouts.app')

@section('content')
<style>
    /* Animasi masuk halaman agar smooth */
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Styling scrollbar untuk list komentar */
    .list-komentar::-webkit-scrollbar {
        width: 5px;
    }
    .list-komentar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .list-komentar::-webkit-scrollbar-thumb {
        background: #4e73df;
        border-radius: 10px;
    }

    /* Efek hover pada gambar */
    .img-zoom {
        transition: transform 0.3s ease;
    }
    .img-zoom:hover {
        transform: scale(1.02);
    }
</style>

<div class="container mt-5 fade-in-up">
    <div class="card border-0 shadow-lg p-0 rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                <img src="{{ asset('storage/' . $produk->foto_produk) }}" 
                     class="img-fluid rounded-4 shadow img-zoom" 
                     alt="{{ $produk->nama_produk }}"
                     style="max-height: 450px; object-fit: cover;">
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-primary-soft text-primary rounded-pill px-3 mb-2" style="background-color: #eef2ff;">Edisi UKK 2026</span>
                        <h2 class="fw-bold text-dark mb-1">{{ $produk->nama_produk }}</h2>
                    </div>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                
                <p class="text-muted lh-lg mb-4">{{ $produk->deskripsi }}</p>
                
                <hr class="opacity-10 mb-4">
                
                <h5 class="fw-bold mb-3 text-dark d-flex align-items-center">
                    <i class="bi bi-chat-left-text-fill me-2 text-primary"></i> Komentar & Rating
                </h5>

                <div class="list-komentar mb-4" style="max-height: 350px; overflow-y: auto; padding-right: 10px;">
                    @forelse($produk->komentars as $k)
                        <div class="mb-4">
                            <div class="p-3 bg-white border border-light rounded-4 shadow-sm position-relative">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                            {{ strtoupper(substr($k->user->name, 0, 1)) }}
                                        </div>
                                        <strong class="text-dark small">{{ $k->user->name }}</strong> 
                                    </div>
                                    <span class="text-warning small fw-bold">⭐ {{ $k->rating ?? '5' }}</span>
                                </div>
                                <p class="mb-1 small text-secondary">{{ $k->isi_komentar }}</p>
                                <small class="text-muted d-block" style="font-size: 10px;">
                                    <i class="bi bi-clock me-1"></i>{{ $k->created_at->diffForHumans() }}
                                </small>
                            </div>

                            @if($k->balasan_admin)
                                <div class="mt-2 ms-5 p-3 rounded-4 shadow-sm position-relative" style="background-color: #f8faff; border-left: 4px solid #0dcaf0;">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-patch-check-fill text-info me-2"></i>
                                        <small class="text-info fw-bold">Balasan Admin</small>
                                    </div>
                                    <p class="mb-0 small text-dark">{{ $k->balasan_admin }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-chat-dots text-muted display-4"></i>
                            <p class="text-muted mt-2 small italic">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    @endforelse
                </div>

                @auth
                <div class="card border-0 rounded-4 shadow-sm" style="background-color: #fcfdff;">
                    <div class="card-body p-3">
                        <form action="{{ route('komentar.store', $produk->id) }}" method="POST">
                            @csrf
                            <div class="mb-3 d-flex align-items-center gap-3">
                                <label class="small fw-bold text-dark">Rating Anda:</label>
                                <select name="rating" class="form-select form-select-sm w-auto border-0 shadow-sm rounded-pill px-3">
                                    <option value="5">⭐⭐⭐⭐⭐ (Sempurna)</option>
                                    <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                                    <option value="3">⭐⭐⭐ (Cukup)</option>
                                    <option value="2">⭐⭐ (Kurang)</option>
                                    <option value="1">⭐ (Buruk)</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <input type="text" name="isi_komentar" class="form-control border-0 shadow-sm px-4" 
                                       style="border-radius: 25px 0 0 25px; height: 50px;" 
                                       placeholder="Bagikan pendapat Anda..." required>
                                <button class="btn btn-primary px-4 shadow-sm fw-bold" 
                                        style="border-radius: 0 25px 25px 0; transition: 0.3s;" type="submit">
                                    Kirim <i class="bi bi-send-fill ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @else
                <div class="alert alert-light py-3 small rounded-pill text-center border shadow-sm">
                    <i class="bi bi-info-circle me-2"></i> 
                    Silakan <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">login</a> untuk memberikan ulasan.
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection