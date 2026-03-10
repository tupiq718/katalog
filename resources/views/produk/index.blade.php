@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h1>Selamat Datang di UKK</h1>
    <p class="lead">Silakan login untuk memberikan komentar pada produk kami.</p>
    <hr>
    <div class="row">
        @forelse($produks as $p)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('storage/' . $p->foto_produk) }}" class="card-img-top" alt="produk">
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->nama_produk }}</h5>
                        <a href="/produk/{{ $p->id }}" class="btn btn-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Belum ada produk yang diupload oleh Admin.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection