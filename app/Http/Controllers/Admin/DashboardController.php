<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Produk;
use App\Models\Pesanan; // Sesuaikan jika model Anda bernama Pesanan


class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();
        $bulanIni = Carbon::now()->month;

        // ================= 1. METRIK ATAS =================
        // Menggunakan 'dibuat_pada' dan 'status_pesanan'
        $pendapatanHariIni = Pesanan::whereDate('dibuat_pada', $hariIni)
            ->where('status_pesanan', 'Selesai')
            ->sum('total_harga');

        $pendapatanBulanIni = Pesanan::whereMonth('dibuat_pada', $bulanIni)
            ->where('status_pesanan', 'Selesai')
            ->sum('total_harga');

        $pesananPending = Pesanan::where('status_pesanan', 'Pending')->count();
        $stokMenipisCount = Produk::where('stok', '<', 5)->count();

        // ================= 2. TABEL & LIST BAWAH =================
        // Ambil 5 pesanan terbaru (menggunakan 'dibuat_pada')
        $pesananTerbaru = Pesanan::with('pengguna')->orderBy('dibuat_pada', 'desc')->take(5)->get();

        $produkStokMenipis = Produk::where('stok', '<', 5)->orderBy('stok', 'asc')->take(5)->get();

        // ================= 3. DATA GRAFIK PENJUALAN (PER BULAN - TAHUN INI) =================
        $labelGrafikBulan = [];
        $dataGrafikPendapatan = [];
        $tahunIni = Carbon::now()->year;

        // Melakukan perulangan dari bulan 1 (Januari) sampai 12 (Desember)
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            // Mengambil singkatan nama bulan (Jan, Feb, Mar, dst)
            $namaBulan = Carbon::create()->month($bulan)->translatedFormat('M');
            $labelGrafikBulan[] = $namaBulan;

            // Menghitung total pendapatan per bulan pada tahun ini
            $dataGrafikPendapatan[] = Pesanan::whereYear('dibuat_pada', $tahunIni)
                ->whereMonth('dibuat_pada', $bulan)
                ->where('status_pesanan', 'Selesai')
                ->sum('total_harga');
        }

        // ================= 4. DATA DISTRIBUSI KATEGORI =================
        // Menghitung jumlah produk berdasarkan isi kolom 'kategori' di tabel produk
        $distribusiKategori = Produk::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->get();

        $labelKategori = [];
        $dataKategori = [];

        foreach ($distribusiKategori as $item) {
            // Jika ada produk yang kolom kategorinya kosong (NULL), kita kelompokkan sebagai 'Lainnya'
            $namaKategori = $item->kategori ? $item->kategori : 'Lainnya';

            $labelKategori[] = $namaKategori;
            $dataKategori[] = $item->total;
        }

        // Kirim semua data ke View
        return view('admin.dashboard.index', compact(
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'pesananPending',
            'stokMenipisCount',
            'pesananTerbaru',
            'produkStokMenipis',
            'labelGrafikBulan',
            'dataGrafikPendapatan',
            'labelKategori',      // <-- Pastikan ini tetap ada
            'dataKategori'        // <-- Pastikan ini tetap ada
        ));
    }
}
