<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Role;

class AdminPenggunaController extends Controller
{
    public function index(Request $request)
    {
        // Panggil relasi roles
        $query = User::with('role');

        // Fitur Pencarian
        if ($request->filled('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%')
                ->orWhere('email', 'like', '%' . $request->cari . '%');
        }

        // Ambil data dengan paginasi (10 per halaman sesuai desain)
        $pengguna = $query->orderBy('created_at', 'desc')->paginate(10);

        // Perhitungan Metrik
        $metrik = [
            'total' => User::count(),
            'aktif' => User::where('status', 'Aktif')->count(),
            'diblokir' => User::where('status', 'Diblokir')->count(),
            // Pengguna baru dalam 7 hari terakhir
            'baru_minggu_ini' => User::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
        ];

        $rolesList = Role::all();

        // Jangan lupa tambahkan 'rolesList' ke dalam compact
        return view('admin.pengguna.index', compact('pengguna', 'metrik', 'rolesList'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            // Validasi unik email kecuali untuk user ini sendiri
            'email' => 'required|email|unique:users,email,' . $id,
            'no_telp' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:Aktif,Nonaktif,Diblokir'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'role_id' => $request->role_id,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Data dan status pengguna berhasil diperbarui!');
    }
}
