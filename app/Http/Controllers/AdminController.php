<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Tampilan Dashboard Utama
public function dashboard()
{
    // Mengambil produk beserta jumlah komentarnya dan rata-rata rating
    $produks = Produk::withCount('komentars')->withAvg('komentars', 'rating')->get();
    return view('admin.dashboard', compact('produks'));
}

    // List Produk (Read)
public function index()
{
    // Mengambil produk dengan pagination, menghitung jumlah komentar, dan rata-rata rating
    $produks = Produk::withCount('komentars')
                     ->withAvg('komentars', 'rating')
                     ->latest()
                     ->paginate(10);

    return view('admin.produk.index', compact('produks'));
}

    // Form Tambah Produk
    public function create() { return view('admin.produk.create'); }

    // Simpan Produk Baru (Create)
public function store(Request $request)
{
    $request->validate([
        'nama_produk' => 'required',
        'deskripsi' => 'required', // Pastikan divalidasi
        'foto_produk' => 'image|mimes:jpeg,png,jpg|max:10240'
    ]);

    $path = $request->file('foto_produk')->store('produk', 'public');

    Produk::create([
        'nama_produk' => $request->nama_produk,
        'deskripsi' => $request->deskripsi, // BARIS INI WAJIB ADA
        'foto_produk' => $path,
    ]);

    return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambah!');
}

    // Form Edit Produk
public function edit($id)
{
    $produk = \App\Models\Produk::findOrFail($id);
    
    // Pastikan path-nya benar: admin/produk/edit.blade.php
    return view('admin.produk.edit', compact('produk'));
}

public function update(Request $request, $id)
{
    $produk = Produk::findOrFail($id);
    
    $request->validate([
        'nama_produk' => 'required',
        'deskripsi' => 'required',
    ]);

    $data = [
        'nama_produk' => $request->nama_produk,
        'deskripsi' => $request->deskripsi,
    ];

    // Cek jika ada foto baru yang diupload
    if ($request->hasFile('foto_produk')) {
        $path = $request->file('foto_produk')->store('produk', 'public');
        $data['foto_produk'] = $path;
    }

    $produk->update($data);

    return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
}

    // Hapus Produk (Delete)
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        
        // Hapus file foto dari folder storage
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }
        
        $produk->delete();
        return redirect('/admin/produk')->with('success', 'Produk berhasil dihapus');
    }

public function showUlasan($id)
{
    // Mengambil produk beserta ulasan dan nama user yang memberikannya
    $produk = \App\Models\Produk::with('komentars.user')->findOrFail($id);
    return view('admin.produk.ulasan', compact('produk'));
}

public function destroyKomentar($id)
{
    // Cari komentar berdasarkan ID
    $komentar = \App\Models\Komentar::findOrFail($id);
    
    // Hapus komentar tersebut
    $komentar->delete();

    // Kembali ke halaman sebelumnya dengan pesan sukses
    return back()->with('success', 'Komentar berhasil dihapus oleh admin!');
}

public function balasKomentar(Request $request, $id)
{
    $request->validate(['balasan_admin' => 'required']);
    
    $komentar = \App\Models\Komentar::findOrFail($id);
    $komentar->update([
        'balasan_admin' => $request->balasan_admin
    ]);

    return back()->with('success', 'Balasan berhasil dikirim!');
}
}