@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-5">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold text-primary">Katalog Siswa</h1>
            <p class="text-muted">Temukan berbagai</p>
            <hr class="w-25 mx-auto">
        </div>
    </div>

    <div class="row">
        @forelse($produks as $p)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    @if($p->foto_produk)
                        <img src="{{ asset('storage/' . $p->foto_produk) }}" class="card-img-top" alt="{{ $p->nama_produk }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            No Image
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $p->nama_produk }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($p->deskripsi, 80) }}</p>
                        
                        <div class="mt-auto">
                            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-primary w-100">Lihat Detail & Komentar</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12 text-center">
                <div class="alert alert-info">Wah, katalognya masih kosong nih!</div>
            </div>
        @endforelse
    </div>
</div>
@endsection