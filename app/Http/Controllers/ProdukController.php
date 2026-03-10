<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Mengambil semua produk untuk ditampilkan di halaman depan
        $produks = Produk::latest()->get();
        return view('welcome', compact('produks'));
    }

public function show($id)
{
    $produk = Produk::with('komentars.user')->findOrFail($id);
    
    // Tambahkan 'produk.' di depannya karena file berada di dalam folder produk
    return view('layouts.produk_detail', compact('produk')); 
}
}
