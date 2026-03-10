@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-white fw-bold">
                    ✏️ Edit Produk: {{ $produk->nama_produk }}
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf 
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="5" required>{{ $produk->deskripsi }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Produk (Kosongkan jika tidak diganti)</label>
                            <input type="file" name="foto_produk" class="form-control">
                            <div class="mt-2 text-muted small">Foto saat ini:</div>
                            <img src="{{ asset('storage/' . $produk->foto_produk) }}" class="img-thumbnail mt-1" width="150">
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection