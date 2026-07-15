<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Hitung Metrik Utama (Mengabaikan pesanan yang Dibatalkan)
        $pesananValid = Pesanan::where('status_pesanan', '!=', 'Dibatalkan');

        $totalOmzet = $pesananValid->sum('total_harga');
        $totalTransaksi = $pesananValid->count();
        $rataRata = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

        // Simulasi Target Kuartal (Bisa disesuaikan atau diambil dari database nanti)
        $targetOmzet = 300000000; // Rp 300 Juta
        $persentaseTarget = $targetOmzet > 0 ? ($totalOmzet / $targetOmzet) * 100 : 0;
        $sisaTarget = $targetOmzet - $totalOmzet;

        // 2. Ambil Produk Terlaris (Top 4)
        $produkTerlaris = DetailPesanan::select('id_produk', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(jumlah * harga) as total_revenue'))
            ->groupBy('id_produk')
            ->orderByDesc('total_terjual')
            ->take(4)
            ->with('produk') // Panggil relasi produk
            ->get();

        // 3. Rincian Transaksi Terbaru
        $transaksiTerbaru = Pesanan::with('pengguna')
            ->orderBy('dibuat_pada', 'desc')
            ->paginate(5);

        // 4. Data untuk Grafik Line Chart (7 Hari Terakhir)
        $grafikTanggal = [];
        $grafikPendapatan = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');
            $pendapatanHarian = Pesanan::where('status_pesanan', '!=', 'Dibatalkan')
                ->whereDate('dibuat_pada', $tanggal)
                ->sum('total_harga');

            $grafikTanggal[] = Carbon::parse($tanggal)->format('d M');
            $grafikPendapatan[] = $pendapatanHarian;
        }

        return view('admin.laporan.index', compact(
            'totalOmzet',
            'totalTransaksi',
            'rataRata',
            'targetOmzet',
            'persentaseTarget',
            'sisaTarget',
            'produkTerlaris',
            'transaksiTerbaru',
            'grafikTanggal',
            'grafikPendapatan'
        ));
    }
}
