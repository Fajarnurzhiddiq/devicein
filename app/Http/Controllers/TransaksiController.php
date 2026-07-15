<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pesanan;

class TransaksiController extends Controller
{
    public function index()
    {
        // Ambil riwayat pesanan milik user yang sedang login, urutkan dari yang terbaru
        // Eager load relasi detailPesanan dan produk untuk mengambil gambar
        $riwayat = Pesanan::with(['detailPesanan.produk'])
            ->where('id_pengguna', Auth::id())
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        return view('transaksi.index', compact('riwayat'));
    }

    public function show($id)
    {
        // Ambil data pesanan beserta relasi alamat dan detail pesanan (lengkap dengan produknya)
        $pesanan = Pesanan::with(['alamat', 'detailPesanan.produk'])
            ->where('id', $id)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        return view('transaksi.detail', compact('pesanan'));
    }
}
