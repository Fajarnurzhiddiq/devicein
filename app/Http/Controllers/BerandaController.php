<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kontak;

class BerandaController extends Controller
{
    public function index()
    {
        // Mengambil 4 produk terbaru dari database untuk bagian "HOT SALE"
        // Jika database masih kosong, ini tidak akan error, hanya akan kosong di tampilan.
        $produkTerbaru = Produk::latest()->take(4)->get();

        return view('beranda.beranda', compact('produkTerbaru'));
    }

    public function kirimPesan(Request $request)
    {
        // Validasi input form kontak
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'pesan' => 'required|string'
        ]);

        // Simpan langsung ke tabel kontak sesuai struktur
        Kontak::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan
        ]);

        return back()->with('success_kontak', 'Pesan Anda berhasil dikirim!');
    }
}
