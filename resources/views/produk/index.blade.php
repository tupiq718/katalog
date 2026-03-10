@extends('layouts.app')

@section('content')
<style>
    /* 1. Efek Masuk Halaman (Smooth Transition) */
    .main-wrapper {
        animation: fadeIn 0.8s ease-out;
        background: #f8faff;
        min-height: 100vh;
        padding-bottom: 50px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 2. Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        padding: 60px 0;
        border-radius: 0 0 50px 50px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(78, 115, 223, 0.2);
    }

    /* 3. Kartu Produk Modern */
    .product-card {
        background: #fff;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(78, 115, 223, 0.15);
    }

    .image-container {
        position: relative;
        overflow: hidden;
        height: 200px;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.1);
    }

    /* 4. Badge & Text */
    .badge-category {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.9);
        color: #4e73df;
        font-weight: bold;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
    }

    .product-body {
        padding: 20px;
        flex-grow: 1;
    }

    .product-title {
        font-weight: 800;
        color: #333;
        font-size: 1.2rem;
        margin-bottom: 5px;
    }

    .product-desc {
        color: #777;
        font-size: 0.9rem;
        height: 40px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* 5. Tombol Modern */
    .btn-detail {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 0;
        font-weight: 600;
        width: 100%;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-detail:hover {
        color: white;
        filter: brightness(1.1);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }
</style>

<div class="main-wrapper">
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="fw-bold display-5">Katalog Siswa</h1>
            <p class="lead opacity-75">Temukan berbagai karya menarik dari siswa berbakat kami</p>
        </div>
    </section>

    <div class="container">
        <div class="row g-4">
            {{-- Mulai Loop Produk (Sesuaikan dengan variabel dari Controller kamu) --}}
            @foreach($produks as $produk)
            <div class="col-md-4 col-sm-6">
                <div class="product-card">
                    <div class="image-container">
                        <img src="{{ asset('storage/' . $produk->foto) }}" class="product-image" alt="{{ $produk->nama_produk }}">
                        <span class="badge-category">UKK 2026</span>
                    </div>
                    <div class="product-body">
                        <h5 class="product-title">{{ $produk->nama_produk }}</h5>
                        <p class="product-desc">{{ $produk->deskripsi }}</p>
                        <div class="mt-3">
                            <a href="{{ url('produk/' . $produk->id) }}" class="btn-detail">
                                <i class="fas fa-eye me-2"></i> Lihat Detail & Komentar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            {{-- Selesai Loop --}}
        </div>
    </div>
</div>
@endsection