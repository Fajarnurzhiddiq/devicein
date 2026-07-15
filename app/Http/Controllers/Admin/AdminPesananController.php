<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Carbon\Carbon;

class AdminPesananController extends Controller
{
    public function index(Request $request)
    {
        // Panggil relasi pengguna (pastikan model Pesanan memiliki relasi belongsTo ke model User/Pengguna)
        $query = Pesanan::with('pengguna');

        // 1. Fitur Filter Pencarian (Nama Pelanggan atau ID Pesanan)
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                // Jika mencari dengan angka ID
                $q->where('id', 'like', "%{$cari}%")
                    // Atau mencari berdasarkan nama pelanggan
                    ->orWhereHas('pengguna', function ($qUser) use ($cari) {
                        $qUser->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        // 2. Fitur Filter Status
        if ($request->filled('status') && $request->status != 'semua') {
            $query->where('status_pesanan', $request->status);
        }

        // 3. Fitur Filter Waktu
        if ($request->filled('waktu')) {
            if ($request->waktu == '7_hari') {
                $query->where('dibuat_pada', '>=', Carbon::now()->subDays(7));
            } elseif ($request->waktu == '30_hari') {
                $query->where('dibuat_pada', '>=', Carbon::now()->subDays(30));
            }
        }

        // Ambil data pesanan dengan paginasi
        $pesanan = $query->orderBy('dibuat_pada', 'desc')->paginate(10);

        // 4. Hitung Metrik untuk Kotak di Atas
        $metrik = [
            'pending' => Pesanan::where('status_pesanan', 'Pending')->count(),
            'dibayar' => Pesanan::where('status_pesanan', 'Dibayar')->count(),
            'diproses' => Pesanan::where('status_pesanan', 'Diproses')->count(),
            'dikirim' => Pesanan::where('status_pesanan', 'Dikirim')->count(),
            'selesai' => Pesanan::where('status_pesanan', 'Selesai')->count(),
            'dibatalkan' => Pesanan::where('status_pesanan', 'Dibatalkan')->count(),
        ];

        return view('admin.pesanan.index', compact('pesanan', 'metrik'));
    }

    public function show($id)
    {
        // Tambahkan 'alamat' ke dalam pemanggilan relasi
        $pesanan = Pesanan::with(['pengguna', 'detailPesanan.produk', 'alamat'])->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $request->validate([
            'status_pesanan' => 'required|string',
            // no_resi opsional, jaga-jaga jika Anda ingin menambahkan fitur resi pengiriman
            'no_resi' => 'nullable|string'
        ]);

        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
            // 'no_resi' => $request->no_resi, // Buka komen ini jika di tabel pesanan sudah ada kolom no_resi
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
