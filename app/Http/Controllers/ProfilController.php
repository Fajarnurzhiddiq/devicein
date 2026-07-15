<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Alamat;
use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Menggunakan 'id_pengguna' sesuai struktur tabel Anda
        $daftarAlamat = Alamat::where('id_pengguna', $user->id)->get();

        return view('profil.index', compact('user', 'daftarAlamat'));
    }

    public function updateFoto(Request $request)
    {
        // 1. Validasi file gambar
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. MENGAMBIL DATA USER SEBAGAI ELOQUENT MODEL (Ini solusi errornya)
        $user = User::find(Auth::id());

        // 3. Jika ada file yang diunggah
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');

            // Membuat nama file yang unik
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Memindahkan file ke folder public/images
            $file->move(public_path('images'), $fileName);

            // Menghapus foto profil lama dari server
            if ($user->profil_picture && $user->profil_picture !== 'default.png' && $user->profil_picture !== 'default.jpg') {
                $oldPath = public_path('images/' . $user->profil_picture);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // 4. Update data karena sekarang $user sudah pasti sebuah Model
            $user->profil_picture = $fileName;
            $user->save();

            return back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        return back()->with('error', 'Gagal mengunggah foto profil.');
    }

    public function updateInfo(Request $request)
    {
        // Karena satu rute menangani dua modal berbeda, kita tidak mensyaratkan kedua kolom wajib diisi bersamaan
        $request->validate([
            'name' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
        ]);

        // Mengambil data user sebagai Model agar aman dari error
        $user = User::find(Auth::id());

        // Jika request mengirimkan 'name'
        if ($request->has('name')) {
            $user->name = $request->name;
        }

        // Jika request mengirimkan 'no_telp'
        if ($request->has('no_telp')) {
            $user->no_telp = $request->no_telp;
        }

        $user->save();

        return back()->with('success', 'Informasi profil berhasil diperbarui!');
    }

    public function tambahAlamat(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'label' => 'required|string|max:100',
            'penerima' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
            'alamat_lengkap' => 'required|string',
        ]);

        // Menyimpan ke database (Tabel alamat)
        Alamat::create([
            'id_pengguna' => Auth::id(), // ID user yang sedang login
            'label' => $request->label,
            'penerima' => $request->penerima,
            'telepon' => $request->telepon,
            'kota' => $request->kota,
            'kode_pos' => $request->kode_pos,
            'alamat_lengkap' => $request->alamat_lengkap,
        ]);

        return back()->with('success', 'Alamat pengiriman berhasil ditambahkan!');
    }

    public function updateAlamat(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'penerima' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
            'alamat_lengkap' => 'required|string',
        ]);

        $alamat = Alamat::where('id', $id)->where('id_pengguna', Auth::id())->firstOrFail();

        $alamat->update([
            'label' => $request->label,
            'penerima' => $request->penerima,
            'telepon' => $request->telepon,
            'kota' => $request->kota,
            'kode_pos' => $request->kode_pos,
            'alamat_lengkap' => $request->alamat_lengkap,
        ]);

        return back()->with('success', 'Alamat pengiriman berhasil diperbarui!');
    }

    public function hapusAlamat($id)
    {
        $alamat = Alamat::where('id', $id)->where('id_pengguna', Auth::id())->firstOrFail();
        $alamat->delete();

        return back()->with('success', 'Alamat pengiriman berhasil dihapus!');
    }

    public function setUtama($id)
    {
        // 1. Reset semua alamat milik user ini menjadi BUKAN utama (false)
        Alamat::where('id_pengguna', Auth::id())->update(['is_utama' => false]);

        // 2. Set alamat yang dipilih menjadi utama (true)
        Alamat::where('id', $id)->where('id_pengguna', Auth::id())->update(['is_utama' => true]);

        return back()->with('success', 'Alamat utama berhasil diubah!');
    }
}
