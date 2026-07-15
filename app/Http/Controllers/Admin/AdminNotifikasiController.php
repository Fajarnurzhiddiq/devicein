<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notifikasi;

class AdminNotifikasiController extends Controller
{
    // Halaman Penuh Notifikasi
    public function index()
    {
        // Ambil semua notifikasi dengan paginasi
        $notifikasi = Notifikasi::latest()->paginate(15);
        return view('admin.notifikasi.index', compact('notifikasi'));
    }

    // Tandai Semua Sudah Dibaca
    public function markAllRead()
    {
        Notifikasi::where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    // Opsional: Tandai 1 notif dibaca saat diklik
    public function markAsRead($id)
    {
        $notif = Notifikasi::findOrFail($id);
        $notif->update(['is_read' => true]);

        // Redirect ke URL tujuan notifikasi tersebut (jika ada)
        if ($notif->url) {
            return redirect($notif->url);
        }
        return back();
    }
}
