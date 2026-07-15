<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class AdminProdukController extends Controller
{
    public function index(Request $request)
    {
        // Memulai query builder
        $query = Produk::query();

        // Fitur Pencarian berdasarkan nama produk
        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        // Fitur Filter berdasarkan kategori
        if ($request->filled('kategori') && $request->kategori != 'semua') {
            $query->where('kategori', $request->kategori);
        }

        // --- [TAMBAHAN] Fitur Filter Stok Menipis dari Dashboard ---
        if ($request->get('stok') === 'menipis') {
            $query->where('stok', '<=', 5);
        }
        // -----------------------------------------------------------

        // Ambil daftar kategori unik untuk dropdown filter
        $kategoriList = Produk::select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori');

        // Paginasi: Tampilkan 10 produk per halaman
        $produk = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.produk.index', compact('produk', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:150',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'spesifikasi' => 'nullable|string',
            // Validasi file gambar (opsional)
            'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $dataUpdate = [
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'spesifikasi' => $request->spesifikasi,
        ];

        // Logika jika ada file gambar baru yang diunggah
        if ($request->hasFile('gambar_produk')) {
            // Hapus gambar lama dari folder (jika bukan default)
            if ($produk->gambar_produk && $produk->gambar_produk !== 'default_product.jpg') {
                $pathLama = public_path('images/product/' . $produk->gambar_produk);
                if (file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }

            // Simpan gambar baru
            $file = $request->file('gambar_produk');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/product'), $namaFile);

            // Masukkan nama file baru ke array update
            $dataUpdate['gambar_produk'] = $namaFile;
        }

        $produk->update($dataUpdate);

        return back()->with('success', 'Produk beserta detailnya berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'spesifikasi' => 'nullable|string',
            'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Default gambar jika admin tidak mengunggah foto
        $namaFile = 'default_product.jpg';

        if ($request->hasFile('gambar_produk')) {
            $file = $request->file('gambar_produk');

            // 1. Ambil nama asli murni dari file yang di-upload (misal: samsung3.jpg)
            $namaFile = $file->getClientOriginalName();

            // 2. Pindahkan file ke folder yang benar.
            // Catatan: Sesuai struktur frontend kita sebelumnya, path yang tepat adalah 'images/products'
            $file->move(public_path('images/products'), $namaFile);

            // 3. Simpan nama file ke array/variabel yang akan di-insert ke database
            $validatedData['gambar_produk'] = $namaFile;
        }

        Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'spesifikasi' => $request->spesifikasi,
            'gambar_produk' => $namaFile,
        ]);

        return back()->with('success', 'Produk baru berhasil ditambahkan ke katalog!');
    }
}
