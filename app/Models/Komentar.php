<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Komentar extends Model
{
    use HasFactory;

    // Tambahkan 'balasan_admin' ke dalam array fillable ini
    protected $fillable = [
        'produk_id', 
        'user_id', 
        'isi_komentar', 
        'rating', 
        'balasan_admin' // WAJIB ADA AGAR BISA DISIMPAN
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}