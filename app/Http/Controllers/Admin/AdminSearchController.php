<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\User;

class AdminSearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('q');

        // Jika form kosong, kembali ke halaman sebelumnya
        if (!$keyword) {
            return back();
        }

        // 1. CARI PRODUK (Berdasarkan nama atau kategori)
        $hasilProduk = Produk::where('nama', 'like', '%' . $keyword . '%')
            ->orWhere('kategori', 'like', '%' . $keyword . '%')
            ->get();

        // 2. CARI PENGGUNA (Berdasarkan nama atau email)
        $hasilPengguna = User::with('role')
            ->where('name', 'like', '%' . $keyword . '%')
            ->orWhere('email', 'like', '%' . $keyword . '%')
            ->get();

        // 3. CARI PESANAN (Logika Cerdas)
        // Mengecek apakah admin mengetik format invoice misal: INV-202606-007
        $orderIdMatch = null;
        if (preg_match('/INV-\d{6}-(\d+)/i', $keyword, $matches)) {
            // Jika format cocok, ambil angka terakhirnya (007 menjadi 7)
            $orderIdMatch = (int) $matches[1];
        }

        $hasilPesanan = Pesanan::with('pengguna')
            ->where(function ($query) use ($keyword, $orderIdMatch) {
                if ($orderIdMatch) {
                    // Cari berdasarkan ID hasil ekstrak Invoice
                    $query->where('id', $orderIdMatch);
                } else {
                    // Cari berdasarkan ID langsung ATAU nama pelanggan
                    if (is_numeric($keyword)) {
                        $query->where('id', $keyword);
                    }
                    $query->orWhereHas('pengguna', function ($q) use ($keyword) {
                        $q->where('name', 'like', '%' . $keyword . '%');
                    });
                }
            })->get();

        return view('admin.hasil_cari', compact('keyword', 'hasilProduk', 'hasilPengguna', 'hasilPesanan'));
    }
}
