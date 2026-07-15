<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Alamat;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Notifikasi;

use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // Fungsi untuk menerima data dari Keranjang
    public function proses(Request $request)
    {
        // Validasi bahwa minimal ada 1 item yang dikirim
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*' => 'integer|exists:keranjang,id'
        ]);

        // Simpan array ID keranjang ke dalam session Laravel
        session(['checkout_items' => $request->items]);

        // Arahkan ke halaman Checkout
        return redirect()->route('checkout.index');
    }

    // Fungsi untuk menampilkan halaman Checkout
    public function index()
    {
        $checkoutItems = session('checkout_items');
        if (!$checkoutItems) {
            return redirect()->route('keranjang.index')->with('error', 'Silakan pilih produk yang ingin di-checkout terlebih dahulu.');
        }

        // Ambil alamat utama user
        $alamatUtama = Alamat::where('id_pengguna', Auth::id())->where('is_utama', true)->first();

        // Ambil SEMUA daftar alamat milik user untuk ditampilkan di modal popup
        $daftarAlamat = Alamat::where('id_pengguna', Auth::id())->get();

        $keranjang = Keranjang::with('produk')
            ->where('id_pengguna', Auth::id())
            ->whereIn('id', $checkoutItems)
            ->get();

        $subtotal = 0;
        foreach ($keranjang as $item) {
            if ($item->produk) {
                $subtotal += ($item->produk->harga * $item->jumlah);
            }
        }

        $biayaPengiriman = 25000;
        $totalHarga = $subtotal + $biayaPengiriman;

        // Tambahkan $daftarAlamat ke fungsi compact
        return view('checkout.index', compact('alamatUtama', 'daftarAlamat', 'keranjang', 'subtotal', 'biayaPengiriman', 'totalHarga'));
    }

    public function bayar(Request $request)
    {
        $request->validate([
            'id_alamat_terpilih' => 'required|integer',
            'metode_pengiriman' => 'required|string',
            'biaya_pengiriman' => 'required|numeric',
            'items' => 'required|array|min:1',
        ]);

        $keranjang = Keranjang::with('produk')
            ->whereIn('id', $request->items)
            ->where('id_pengguna', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Pesanan tidak valid.');
        }

        // Kalkulasi Server-Side (Aman dari manipulasi inspeksi element)
        $subtotal = 0;
        foreach ($keranjang as $item) {
            $subtotal += ($item->produk->harga * $item->jumlah);
        }
        $totalHarga = $subtotal + $request->biaya_pengiriman;

        // 1. Simpan data ke tabel pesanan
        $pesanan = Pesanan::create([
            'id_pengguna' => Auth::id(),
            'id_alamat' => $request->id_alamat_terpilih,
            'total_harga' => $totalHarga,
            'metode_pembayaran' => 'Midtrans Payment', // <-- Jadikan default statis
            'status_pesanan' => 'Pending',
            'metode_pengiriman' => $request->metode_pengiriman,
            'dibuat_pada' => now(),
        ]);

        Notifikasi::create([
            'judul' => 'Pesanan Baru #INV-' . now()->format('Ym') . '-' . str_pad($pesanan->id, 3, '0', STR_PAD_LEFT),
            'pesan' => Auth::user()->name . ' baru saja membuat pesanan senilai Rp ' . number_format($totalHarga, 0, ',', '.'),
            'tipe' => 'info',
            'url' => route('admin.pesanan.show', $pesanan->id)
        ]);

        // 2. Simpan data ke tabel detail_pesanan
        $itemDetailsMidtrans = []; // Untuk dikirim sebagai invoice di Midtrans
        foreach ($keranjang as $item) {
            DetailPesanan::create([
                'id_pesanan' => $pesanan->id,
                'id_produk' => $item->id_produk,
                'jumlah' => $item->jumlah,
                'harga' => $item->produk->harga,
                'nama' => $item->produk->nama,
            ]);

            $sisaStok = $item->produk->stok - $item->jumlah;

            if ($sisaStok >= 0 && $sisaStok <= 5) {
                Notifikasi::create([
                    'judul' => 'Peringatan: Stok Menipis!',
                    'pesan' => 'Produk "' . $item->produk->nama . '" hanya tersisa ' . $sisaStok . ' item di gudang setelah pesanan ini.',
                    'tipe' => 'warning',
                    // Arahkan admin ke halaman edit produk terkait
                    'url' => url('/admin/produk')
                ]);
            }

            // Susun item untuk struktur data Midtrans
            $itemDetailsMidtrans[] = [
                'id' => $item->id_produk,
                'price' => (int) $item->produk->harga,
                'quantity' => (int) $item->jumlah,
                'name' => substr($item->produk->nama, 0, 50), // Batasi nama maks 50 karakter
            ];
        }

        // Tambahkan biaya pengiriman sebagai item terpisah di invoice Midtrans
        $itemDetailsMidtrans[] = [
            'id' => 'SHIPPING_FEE',
            'price' => (int) $request->biaya_pengiriman,
            'quantity' => 1,
            'name' => 'Ongkos Kirim (' . $request->metode_pengiriman . ')',
        ];

        // 3. Ambil data alamat untuk detail konsumen Midtrans
        $alamat = Alamat::find($request->id_alamat_terpilih);

        // ================= KONFIGURASI MIDTRANS =================
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN);
        Config::$is3ds = filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN);

        // Buat payload parameter transaksi
        $params = [
            'transaction_details' => [
                'order_id' => 'DEV-IN-' . $pesanan->id . '-' . time(), // ID unik gabungan agar tidak bentrok saat testing berkali-kali
                'gross_amount' => (int) $totalHarga,
            ],
            'item_details' => $itemDetailsMidtrans,
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => $alamat ? $alamat->telepon : '',
                'shipping_address' => [
                    'first_name' => $alamat ? $alamat->penerima : Auth::user()->name,
                    'phone' => $alamat ? $alamat->telepon : '',
                    'address' => $alamat ? $alamat->alamat_lengkap : '',
                    'city' => $alamat ? $alamat->kota : '',
                    'postal_code' => $alamat ? $alamat->kode_pos : '',
                    'country_code' => 'IDN'
                ]
            ]
        ];

        try {
            // Minta Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);

            // 4. Hapus item dari keranjang setelah sukses membuat token payment
            Keranjang::whereIn('id', $request->items)->delete();
            session()->forget('checkout_items');

            // 5. Alihkan user ke halaman konfirmasi pembayaran khusus beserta tokennya
            return view('checkout.pembayaran', compact('pesanan', 'snapToken'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan sistem pembayaran: ' . $e->getMessage());
        }
    }
}
