@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📦 Kelola Rating & Ulasan</h2>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-success">Tambah Produk Baru</a>
    </div>

    <div class="card border-0 shadow-sm p-3">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Rating & Ulasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produks as $p)
                <tr class="align-middle">
                    <td>
                        <img src="{{ asset('storage/' . $p->foto_produk) }}" class="rounded shadow-sm" width="80" height="60" style="object-fit: cover;">
                    </td>
                    <td class="fw-bold">{{ $p->nama_produk }}</td>
                    <td class="text-muted small">{{ Str::limit($p->deskripsi, 50) }}</td>
                    <td>
                        <div class="mb-1">
                            <span class="text-warning fw-bold">⭐ {{ number_format($p->komentars_avg_rating, 1) ?? '0' }}</span>
                            <small class="text-muted">({{ $p->komentars_count }} Ulasan)</small>
                        </div>
                        <a href="{{ route('admin.produk.ulasan', $p->id) }}" class="btn btn-outline-info btn-sm py-0" style="font-size: 0.8rem;">
                            Lihat Detail Ulasan
                        </a>
                    </td>
                    <td>
    <div class="d-flex gap-1">
        <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>
        
        <form action="/admin/produk/{{ $p->id }}" method="POST">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</button>
        </form>
    </div>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $produks->links() }}
        </div>
    </div>
</div>
@endsection