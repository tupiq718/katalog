@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm p-4 rounded-4">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ asset('storage/' . $produk->foto_produk) }}" class="img-fluid rounded-4 shadow-sm" alt="{{ $produk->nama_produk }}">
            </div>
            <div class="col-md-7">
                <div class="d-flex justify-content-between align-items-start">
                    <h2 class="fw-bold text-primary">{{ $produk->nama_produk }}</h2>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-light rounded-pill">Kembali</a>
                </div>
                <p class="text-muted">{{ $produk->deskripsi }}</p>
                <hr>
                
                <h5 class="fw-bold mb-3 text-dark">Komentar & Rating</h5>
                <div class="list-komentar mb-4" style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                    @forelse($produk->komentars as $k)
                        <div class="mb-3">
                            <div class="p-3 bg-white border-start border-primary border-4 rounded shadow-sm">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-dark">{{ $k->user->name }}</strong> 
                                    <span class="text-warning small">⭐ {{ $k->rating ?? '5' }}</span>
                                </div>
                                <p class="mb-0 small text-secondary mt-1">{{ $k->isi_komentar }}</p>
                                <small class="text-muted italic d-block mt-1" style="font-size: 10px;">{{ $k->created_at->diffForHumans() }}</small>
                            </div>

                            @if($k->balasan_admin)
                                <div class="mt-2 ms-4 p-2 bg-light border-start border-info border-4 rounded shadow-sm">
                                    <small class="text-info fw-bold d-block"><i class="bi bi-reply-fill"></i> Balasan Admin:</small>
                                    <p class="mb-0 small text-dark">{{ $k->balasan_admin }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-muted small italic">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    @endforelse
                </div>

                @auth
                <form action="{{ route('komentar.store', $produk->id) }}" method="POST" class="bg-light p-3 rounded-4 border shadow-sm">
                    @csrf
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <label class="small fw-bold text-dark">Beri Rating:</label>
                        <select name="rating" class="form-select form-select-sm w-auto border-0 shadow-sm rounded-pill">
                            <option value="5">⭐⭐⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="1">⭐</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="text" name="isi_komentar" class="form-control border-0 shadow-sm" style="border-radius: 20px 0 0 20px;" placeholder="Tulis komentar..." required>
                        <button class="btn btn-primary px-4 shadow-sm" style="border-radius: 0 20px 20px 0;" type="submit">Kirim</button>
                    </div>
                </form>
                @else
                <div class="alert alert-info py-2 small rounded-pill text-center border-0 shadow-sm">
                    Silakan <a href="{{ route('login') }}" class="fw-bold text-decoration-none">login</a> untuk memberikan komentar.
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection