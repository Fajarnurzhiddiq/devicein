<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use App\Models\Notifikasi;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses data yang dikirim dari form
    public function login(Request $request)
    {
        // 1. Validasi input: pastikan email dan password tidak kosong
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba melakukan login (Auth::attempt akan mencocokkan dengan database)
        // 2. Coba melakukan login
        if (Auth::attempt($credentials)) {
            // Jika berhasil, buat ulang session untuk keamanan
            $request->session()->regenerate();

            // Cek role user yang sedang login
            // Di dalam AuthController.php bagian login:
            if (Auth::user()->role_id == 1) {
                // Jika Admin (Role 1), arahkan ke halaman dashboard admin dengan prefix /admin
                return redirect()->intended('/admin/dashboard');
            } else {
                // Jika User biasa (Role 2), arahkan ke beranda
                return redirect()->intended('/');
            }
        }

        // 3. Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email'); // Tetap simpan email yang diketik agar tidak perlu ngetik ulang
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses data pendaftaran
    public function register(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.'
        ]);

        // 2. Simpan data user baru ke database
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => 2,
            'profil_picture' => 'default.jpg'
        ]);

        Notifikasi::create([
            'judul' => 'Pengguna Baru Bergabung',
            'pesan' => 'Pengguna dengan nama ' . $user->name . ' telah mendaftar ke sistem.',
            'tipe' => 'success',
            'url' => route('admin.pengguna.index')
        ]);

        // --- Auth::login($user); --- (HAPUS ATAU KOMENTARI BARIS INI)

        // 3. Arahkan ke halaman login dengan membawa pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login menggunakan akun baru Anda.');
    }

    // Menampilkan halaman Lupa Sandi
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Memproses penggantian sandi baru
    public function resetPassword(Request $request)
    {
        // 1. Validasi: pastikan email ada di database (exists:users,email) dan sandi minimal 8 karakter
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.exists' => 'Email tidak ditemukan di sistem kami.',
            'password.min' => 'Sandi baru minimal harus 8 karakter.'
        ]);

        // 2. Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // 3. Timpa (update) kata sandi lamanya dengan yang baru (jangan lupa di-hash)
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // 4. Beri pesan sukses dan arahkan kembali ke halaman login
        return redirect()->route('login')->with('success', 'Kata sandi berhasil diubah! Silakan login dengan sandi baru.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Fungsi mengarahkan ke Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Fungsi menangani data setelah berhasil login di Google
    public function handleGoogleCallback()
    {
        try {
            // Ambil data user dari Google
            $googleUser = Socialite::driver('google')->user();

            // Cek apakah user dengan email ini sudah ada di database kita
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Jika belum ada, kita daftarkan otomatis (Register)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    // Google user tidak butuh password untuk login sosmed, 
                    // tapi tabel database kita wajib ada, jadi beri password acak yang kuat
                    'password' => Hash::make(Str::random(24)),
                    'role_id' => 2, // Role 2 = User
                    'profil_picture' => 'default.jpg',
                    'google_id' => $googleUser->getId()
                ]);
            } else {
                // Jika user sudah ada (pernah register manual), tapi belum punya google_id, update datanya
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId()
                    ]);
                }
            }

            // Loginkan user ke dalam sistem kita
            Auth::login($user);

            // Arahkan ke beranda
            return redirect()->intended('/');
        } catch (\Exception $e) {
            // Jika batal login atau terjadi error, kembalikan ke halaman login dengan pesan error
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal login menggunakan Google. Silakan coba lagi.'
            ]);
        }
    }
}
