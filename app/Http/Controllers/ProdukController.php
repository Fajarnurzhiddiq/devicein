<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function cari(Request $request)
    {
        // 1. Menangkap kata kunci dari input text di navbar (name="keyword")
        $keyword = $request->keyword;

        // 2. Mencari di database yang nama produknya mirip (LIKE) dengan kata kunci
        // Tanda '%' di depan dan belakang berfungsi sebagai wildcard (mencari kata di mana saja, depan, tengah, atau belakang)
        $hasilPencarian = Produk::where('nama', 'LIKE', '%' . $keyword . '%')->latest()->get();

        // 3. Mengembalikan ke halaman khusus hasil pencarian
        return view('produk.hasil_pencarian', compact('hasilPencarian', 'keyword'));
    }

    public function detail($id)
    {
        // Mencari produk berdasarkan ID. Jika tidak ada, otomatis error 404.
        $produk = Produk::findOrFail($id);

        return view('produk.detail', compact('produk'));
    }
}
