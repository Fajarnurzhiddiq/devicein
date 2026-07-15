<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KategoriController extends Controller
{
    public function index()
    {
        // 1. Ambil daftar nama kategori yang ada di database secara unik (tidak duplikat)
        // pluck() digunakan untuk mengambil spesifik nilai kolomnya saja menjadi array
        $daftarKategori = Produk::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori');

        // Jika database masih kosong, kita siapkan array kategori default sesuai desain Anda
        if ($daftarKategori->isEmpty()) {
            $daftarKategori = collect(['Laptop', 'PC', 'HP', 'Konsol']);
        }

        // 2. Siapkan wadah (array) untuk menyimpan produk per kategori
        $dataKategori = [];

        // 3. Looping setiap nama kategori, lalu cari 4 produk terbarunya
        foreach ($daftarKategori as $kategori) {
            $dataKategori[$kategori] = Produk::where('kategori', $kategori)
                ->latest()
                ->take(4) // Hanya ambil maksimal 4 untuk halaman utama kategori
                ->get();
        }

        // 4. Kirim data ke tampilan Blade
        return view('kategori.kategori', compact('daftarKategori', 'dataKategori'));
    }

    public function detail(Request $request, $kategori)
    {
        // Mulai menyusun query untuk mengambil produk berdasarkan kategori yang diklik
        $query = Produk::where('kategori', $kategori);

        // 1. Logika Filter Merek (Mencari dari nama produk)
        if ($request->has('merek') && $request->merek != '') {
            $query->where('nama', 'LIKE', '%' . $request->merek . '%');
        }

        // 2. Logika Pengurutan (Sort)
        if ($request->has('sort')) {
            if ($request->sort == 'termahal') {
                $query->orderBy('harga', 'desc');
            } elseif ($request->sort == 'termurah') {
                $query->orderBy('harga', 'asc');
            } elseif ($request->sort == 'terbaru') {
                $query->latest();
            }
            // Catatan: 'terlaris' tidak bisa digunakan saat ini karena belum ada kolom/tabel yang mencatat jumlah terjual
        } else {
            // Default urutan jika tidak memilih
            $query->latest();
        }

        // Eksekusi query untuk mendapatkan data
        $produkKategori = $query->get();

        // Daftar merek statis untuk tombol di atas (bisa disesuaikan)
        $daftarMerek = ['ASUS', 'LENOVO', 'MSI', 'AXIOO', 'ACER', 'HP', 'APPLE', 'DELL', 'ADVAN'];

        return view('kategori.detail_kategori', compact('produkKategori', 'kategori', 'daftarMerek'));
    }
}
