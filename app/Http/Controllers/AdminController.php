<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Tampilan Dashboard Utama
     * Menampilkan statistik ringkas produk dan ulasan.
     */
    public function dashboard()
    {
        $produks = Produk::withCount('komentars')
                         ->withAvg('komentars', 'rating')
                         ->latest()
                         ->get();
                         
        return view('admin.dashboard', compact('produks'));
    }

    /**
     * List Produk (Read) dengan Pagination
     */
    public function index()
    {
        $produks = Produk::withCount('komentars')
                         ->withAvg('komentars', 'rating')
                         ->latest()
                         ->paginate(10);

        return view('admin.produk.index', compact('produks'));
    }

    /**
     * Form Tambah Produk
     */
    public function create() 
    { 
        return view('admin.produk.create'); 
    }

    /**
     * Simpan Produk Baru (Create)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required', 
            'foto_produk' => 'required|image|mimes:jpeg,png,jpg|max:2048' // Batasi 2MB agar server ringan
        ]);

        // Simpan file ke folder 'public/produk'
        $path = $request->file('foto_produk')->store('produk', 'public');

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'foto_produk' => $path,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan ke katalog!');
    }

    /**
     * Form Edit Produk
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.edit', compact('produk'));
    }

    /**
     * Perbarui Produk (Update)
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['nama_produk', 'deskripsi']);

        // Jika user upload foto baru
        if ($request->hasFile('foto_produk')) {
            // Hapus foto lama dari storage agar tidak menumpuk
            if ($produk->foto_produk) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            
            // Simpan foto baru
            $data['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    /**
     * Hapus Produk (Delete)
     */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        
        // Hapus file fisik foto
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }
        
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk dan gambar terkait telah dihapus');
    }

    /**
     * Menampilkan daftar ulasan per produk
     */
    public function showUlasan($id)
    {
        $produk = Produk::with(['komentars.user'])->findOrFail($id);
        return view('admin.produk.ulasan', compact('produk'));
    }

    /**
     * Menghapus Komentar User
     */
    public function destroyKomentar($id)
    {
        $komentar = Komentar::findOrFail($id);
        $komentar->delete();

        return back()->with('success', 'Komentar berhasil dibersihkan!');
    }

    /**
     * Membalas Komentar User
     */
    public function balasKomentar(Request $request, $id)
    {
        $request->validate([
            'balasan_admin' => 'required|string|min:3'
        ]);
        
        $komentar = Komentar::findOrFail($id);
        
        // Update kolom balasan_admin
        $komentar->update([
            'balasan_admin' => $request->balasan_admin
        ]);

        return back()->with('success', 'Balasan Anda telah terbit di halaman detail produk!');
    }
}