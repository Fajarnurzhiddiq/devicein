<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminProdukController;

// Route untuk menampilkan halaman login (GET)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');

// Route untuk memproses data dari form login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');

// Route untuk menampilkan halaman register (GET)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');

// Route untuk memproses data dari form register (POST)
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');

// Route untuk menampilkan halaman lupa sandi (GET)
Route::get('/lupa-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request')->middleware('guest');

// Route untuk memproses pembaruan kata sandi (POST)
Route::post('/lupa-sandi', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('guest');

// Route Halaman Beranda (Bisa diakses siapa saja / tanpa middleware auth)
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Route untuk memproses form kontak di bagian bawah halaman
Route::post('/kontak', [BerandaController::class, 'kirimPesan'])->name('kontak.kirim');

// Route Logout (Kita tambahkan sekarang agar fitur logout di navbar nanti bisa berfungsi)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute untuk mengirim user ke halaman login Google
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');

// Rute untuk menerima data balik dari Google setelah user berhasil login
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// Route untuk halaman daftar kategori (Bisa diakses Guest maupun User)
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

// Route untuk halaman Detail Kategori (parameter dinamis {kategori})
Route::get('/kategori/{kategori}', [KategoriController::class, 'detail'])->name('kategori.detail');

// Route untuk fitur pencarian produk di Navbar
Route::get('/cari', [ProdukController::class, 'cari'])->name('produk.cari');

// Route untuk halaman Detail Produk
Route::get('/produk/{id}', [App\Http\Controllers\ProdukController::class, 'detail'])->name('produk.detail');

// Rute yang hanya bisa diakses jika sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

    // Rute baru untuk upload foto profil
    Route::post('/profil/update-foto', [ProfilController::class, 'updateFoto'])->name('profil.updateFoto');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
});

// Rute untuk update Nama dan No Telp
Route::post('/profil/update-info', [ProfilController::class, 'updateInfo'])->name('profil.updateInfo');


// Rute untuk menambah alamat baru
Route::post('/profil/tambah-alamat', [ProfilController::class, 'tambahAlamat'])->name('profil.tambahAlamat');

// Rute untuk mengelola Alamat
Route::post('/profil/ubah-alamat/{id}', [ProfilController::class, 'updateAlamat'])->name('profil.updateAlamat');
Route::post('/profil/hapus-alamat/{id}', [ProfilController::class, 'hapusAlamat'])->name('profil.hapusAlamat');
Route::post('/profil/set-utama/{id}', [ProfilController::class, 'setUtama'])->name('profil.setUtama');


// Rute untuk menambahkan produk ke keranjang
Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');

// Rute AJAX untuk memperbarui kuantitas item di keranjang
Route::post('/keranjang/update-kuantitas/{id}', [KeranjangController::class, 'updateKuantitas']);


// Rute untuk menghapus item dari keranjang
Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');

// Rute perantara untuk memproses item yang dicentang
Route::post('/checkout/proses', [App\Http\Controllers\CheckoutController::class, 'proses'])->name('checkout.proses');

// Rute halaman Checkout (GET)
Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');

// Rute untuk mengeksekusi pesanan ke database
Route::post('/checkout/bayar', [App\Http\Controllers\CheckoutController::class, 'bayar'])->name('checkout.bayar');

// Rute Riwayat Transaksi
Route::get('/riwayat-transaksi', [App\Http\Controllers\TransaksiController::class, 'index'])->name('transaksi.index');

// Rute Detail Transaksi
Route::get('/riwayat-transaksi/{id}', [App\Http\Controllers\TransaksiController::class, 'show'])->name('transaksi.detail');

// Rute Wishlist
Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Rute Beli Langsung
Route::post('/beli-langsung', [App\Http\Controllers\KeranjangController::class, 'beliLangsung'])->name('beli.langsung');

// ================= ROUTING KHUSUS ADMIN =================
// Semua rute di dalam grup ini wajib login dan memiliki role_id = 1
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Halaman Dashboard Utama (Pusat Komando)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Halaman Manajemen Produk
    Route::get('/produk', [AdminProdukController::class, 'index'])->name('admin.produk.index');
    Route::post('/produk', [AdminProdukController::class, 'store'])->name('admin.produk.store');

    // Rute Edit & Hapus Produk
    Route::put('/produk/{id}', [AdminProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [AdminProdukController::class, 'destroy'])->name('admin.produk.destroy');

    // Halaman Manajemen Pesanan
    Route::get('/pesanan', [\App\Http\Controllers\Admin\AdminPesananController::class, 'index'])->name('admin.pesanan.index');

    // Rute Detail & Update Status Pesanan
    Route::get('/pesanan/{id}', [\App\Http\Controllers\Admin\AdminPesananController::class, 'show'])->name('admin.pesanan.show');
    Route::put('/pesanan/{id}/status', [\App\Http\Controllers\Admin\AdminPesananController::class, 'updateStatus'])->name('admin.pesanan.updateStatus');

    // Halaman Manajemen Pengguna
    Route::get('/pengguna', [\App\Http\Controllers\Admin\AdminPenggunaController::class, 'index'])->name('admin.pengguna.index');

    Route::put('/pengguna/{id}', [\App\Http\Controllers\Admin\AdminPenggunaController::class, 'update'])->name('admin.pengguna.update');

    // Halaman Laporan Penjualan
    Route::get('/laporan', [\App\Http\Controllers\Admin\AdminLaporanController::class, 'index'])->name('admin.laporan.index');

    // Global Search
    Route::get('/search', [\App\Http\Controllers\Admin\AdminSearchController::class, 'index'])->name('admin.search');

    // Notifikasi
    Route::get('/notifikasi', [\App\Http\Controllers\Admin\AdminNotifikasiController::class, 'index'])->name('admin.notifikasi');
    Route::post('/notifikasi/mark-all-read', [\App\Http\Controllers\Admin\AdminNotifikasiController::class, 'markAllRead'])->name('admin.notifikasi.readAll');
    Route::get('/notifikasi/read/{id}', [\App\Http\Controllers\Admin\AdminNotifikasiController::class, 'markAsRead'])->name('admin.notifikasi.read');

    // Profil Admin
    Route::get('/profil', [\App\Http\Controllers\Admin\AdminProfilController::class, 'index'])->name('admin.profil.index');
    Route::put('/profil/update', [\App\Http\Controllers\Admin\AdminProfilController::class, 'update'])->name('admin.profil.update');
});
