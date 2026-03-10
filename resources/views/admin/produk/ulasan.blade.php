@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">💬 Detail & Balas Ulasan</h2>
            <p class="text-muted">Produk: <span class="text-primary">{{ $produk->nama_produk }}</span></p>
        </div>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Nama Siswa</th>
                        <th>Rating</th>
                        <th>Komentar & Balasan</th>
                        <th>Waktu</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk->komentars as $k)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ $k->user->name }}</span>
                        </td>
                        <td>
                            <span class="text-warning fw-bold">⭐ {{ $k->rating }}</span>
                        </td>
                        <td>
                            <div class="text-wrap" style="max-width: 450px;">
                                <div class="p-2 bg-light rounded mb-2">
                                    <small class="text-muted d-block mb-1">Komentar Siswa:</small>
                                    {{ $k->isi_komentar }}
                                </div>

                                {{-- Bagian Balasan Admin --}}
                                @if($k->balasan_admin)
                                    <div class="ms-3 p-2 border-start border-primary border-4 bg-info bg-opacity-10 rounded">
                                        <small class="text-primary fw-bold d-block mb-1">Balasan Anda (Admin):</small>
                                        {{ $k->balasan_admin }}
                                    </div>
                                @else
                                    <form action="{{ route('admin.komentar.balas', $k->id) }}" method="POST" class="ms-3">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="balasan_admin" class="form-control" placeholder="Tulis balasan untuk siswa..." required>
                                            <button class="btn btn-primary" type="submit">Kirim Balas</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </td>
                        <td>
                            <small class="text-muted">{{ $k->created_at->diffForHumans() }}</small>
                        </td>
                        <td class="text-center pe-4">
                            <form action="{{ route('admin.komentar.destroy', $k->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" 
                                        onclick="return confirm('Hapus komentar dan balasan ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-left-dots fs-1 d-block mb-2"></i>
                            Belum ada ulasan untuk produk ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection