@extends('layouts.app')
@section('content')
<div class="card col-md-8 mx-auto">
    <div class="card-header"><h4>Tambah Produk Baru</h4></div>
    <div class="card-body">
        <form action="/admin/produk" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
<div class="mb-3">
    <label>Deskripsi Produk</label>
    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
</div>
            <div class="mb-3">
                <label>Foto Produk</label>
                <input type="file" name="foto_produk" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
        </form>
    </div>
</div>
@endsection