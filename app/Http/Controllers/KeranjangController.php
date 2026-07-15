<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Keranjang;
use App\Models\Produk;

class KeranjangController extends Controller
{
    public function index()
    {
        // Mengambil data keranjang milik user yang sedang login
        // 'with('produk')' adalah fitur Eager Loading agar Laravel langsung menarik data produk terkait
        $keranjang = Keranjang::with('produk')->where('id_pengguna', Auth::id())->get();

        return view('keranjang.index', compact('keranjang'));
    }

    public function tambah(Request $request)
    {

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Harap login terlebih dahulu untuk memasukkan barang ke keranjang.');
        }
        $request->validate([
            'id_produk' => 'required|integer',
            'jumlah' => 'required|integer|min:1'
        ]);

        $id_produk = $request->id_produk;
        $jumlah_diminta = $request->jumlah;

        // Mengecek stok produk asli
        $produk = \App\Models\Produk::findOrFail($id_produk);

        // Mengecek apakah produk ini sudah ada di keranjang user yang login
        $keranjang = Keranjang::where('id_pengguna', Auth::id())
            ->where('id_produk', $id_produk)
            ->first();

        // Hitung total jumlah jika produk sudah ada di keranjang sebelumnya
        $total_jumlah = $keranjang ? ($keranjang->jumlah + $jumlah_diminta) : $jumlah_diminta;

        // Validasi: Jangan biarkan user memasukkan ke keranjang melebihi stok yang ada
        if ($total_jumlah > $produk->stok) {
            return back()->with('error', 'Maaf, jumlah melebihi batas stok yang tersedia (Sisa stok: ' . $produk->stok . ').');
        }

        if ($keranjang) {
            // Jika sudah ada, cukup update jumlahnya
            $keranjang->update(['jumlah' => $total_jumlah]);
        } else {
            // Jika belum ada, buat record baru
            Keranjang::create([
                'id_pengguna' => Auth::id(),
                'id_produk' => $id_produk,
                'jumlah' => $jumlah_diminta
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function updateKuantitas(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        // Cari item keranjang milik user yang sedang login
        $item = Keranjang::where('id', $id)->where('id_pengguna', \Illuminate\Support\Facades\Auth::id())->first();

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
        }

        // Pastikan jumlah baru tidak melebihi stok produk
        if ($item->produk && $request->jumlah > $item->produk->stok) {
            return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi'], 400);
        }

        // Update jumlah di database
        $item->update([
            'jumlah' => $request->jumlah
        ]);

        return response()->json(['success' => true]);
    }

    public function hapus($id)
    {
        // Cari item keranjang berdasarkan ID dan pastikan itu milik user yang sedang login
        $item = Keranjang::where('id', $id)->where('id_pengguna', \Illuminate\Support\Facades\Auth::id())->firstOrFail();

        // Hapus item dari database
        $item->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function beliLangsung(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Harap login terlebih dahulu untuk melakukan pembelian.');
        }

        $request->validate([
            'id_produk' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        $keranjang = Keranjang::where('id_pengguna', Auth::id())
            ->where('id_produk', $request->id_produk)
            ->first();

        if ($keranjang) {
            $keranjang->jumlah += $request->jumlah;
            $keranjang->save();
        } else {
            // Tangkap hasil create() ke dalam variabel $keranjang
            $keranjang = Keranjang::create([
                'id_pengguna' => Auth::id(),
                'id_produk' => $request->id_produk,
                'jumlah' => $request->jumlah
            ]);
        }

        // ================= KUNCI RAHASIANYA DI SINI =================
        // Daftarkan ID Keranjang ke dalam session sebagai array, 
        // persis seperti yang diharapkan oleh CheckoutController Anda!
        session(['checkout_items' => [$keranjang->id]]);
        // ============================================================

        return redirect()->route('checkout.index');
    }
}