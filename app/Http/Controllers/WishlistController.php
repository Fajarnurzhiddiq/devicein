<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    // Menampilkan halaman semua wishlist
    public function index()
    {
        $wishlists = Wishlist::with('produk')->where('id_pengguna', Auth::id())->get();
        return view('wishlist.index', compact('wishlists'));
    }

    // Fungsi Toggle (Tambah/Hapus) via AJAX
    public function toggle(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id'
        ]);

        $cekWishlist = Wishlist::where('id_pengguna', Auth::id())
            ->where('id_produk', $request->id_produk)
            ->first();

        if ($cekWishlist) {
            // Jika sudah ada, berarti user ingin menghapus
            $cekWishlist->delete();
            return response()->json(['status' => 'removed', 'message' => 'Produk dihapus dari Wishlist']);
        } else {
            // Jika belum ada, tambahkan
            Wishlist::create([
                'id_pengguna' => Auth::id(),
                'id_produk' => $request->id_produk
            ]);
            return response()->json(['status' => 'added', 'message' => 'Produk ditambahkan ke Wishlist']);
        }
    }
}