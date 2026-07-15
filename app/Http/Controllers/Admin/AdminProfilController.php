<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AdminProfilController extends Controller
{
    // Tampilkan Halaman Profil
    public function index()
    {
        $user = Auth::user();
        return view('admin.profil.index', compact('user'));
    }

    // Proses Update Profil
    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profil_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Validasi password opsional (hanya diisi jika ingin ganti password)
            'password' => 'nullable|min:8|confirmed',
        ]);

        // 1. Update Data Dasar
        $user->name = $request->name;
        $user->email = $request->email;

        // 2. Jika ada password baru, enkripsi dan simpan
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 3. Menangani Upload Foto Profil
        if ($request->hasFile('profil_picture')) {
            $file = $request->file('profil_picture');

            // Kita pakai nama asli seperti kesepakatan sebelumnya
            $namaFile = $file->getClientOriginalName();

            // Simpan ke folder public/images/users
            $file->move(public_path('images/users'), $namaFile);

            $user->profil_picture = $namaFile;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
