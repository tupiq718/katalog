<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request, $id)
    {
        // Validasi input dari user
        $request->validate([
            'isi_komentar' => 'required|string|min:3',
            'rating'       => 'required|integer|min:1|max:5',
        ]);

        // Simpan komentar ke database
        Komentar::create([
            'produk_id'    => $id,
            'user_id'      => Auth::id(),
            'isi_komentar' => $request->isi_komentar,
            'rating'       => $request->rating,
        ]);

        return back()->with('success', 'Komentar dan rating kamu berhasil terbit!');
    }
}