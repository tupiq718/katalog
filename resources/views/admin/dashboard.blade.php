@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="list-group list-group-flush">
                    <a href="/admin/dashboard" class="list-group-item list-group-item-action {{ Request::is('admin/dashboard') ? 'active bg-primary' : '' }}">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a href="/admin/produk" class="list-group-item list-group-item-action {{ Request::is('admin/produk*') ? 'active bg-primary' : '' }}">
                        <i class="fas fa-box me-2"></i> Kelola Produk
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="p-3">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 shadow-sm">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h2 class="fw-bold text-primary">Selamat Datang, Admin!</h2>
                    <p class="text-muted fs-5">Gunakan panel kontrol ini untuk mengelola katalog produk aplikasi UKK kamu secara efisien.</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white border-0 shadow-sm">
                                <div class="card-body">
                                    <h6>Total Produk</h6>
                                    <h3>12</h3> </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection