@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/notifikasi.css') }}">
@endpush

@section('content')
<div class="page-header flex-between mb-20">
    <div>
        <h1>Semua Notifikasi</h1>
        <p>Riwayat seluruh aktivitas dan peringatan sistem.</p>
    </div>

    @if($notif_unread > 0)
    <form action="{{ route('admin.notifikasi.readAll') }}" method="POST">
        @csrf
        <button type="submit" class="btn-black">
            <span class="icon">✓</span> Tandai Semua Dibaca
        </button>
    </form>
    @endif
</div>

<div class="detail-card" style="padding: 0;">
    <div class="notif-list-container">
        @forelse($notifikasi as $notif)
        @php
        $bgClass = 'bg-blue'; $icon = '🛒';
        if($notif->tipe == 'success') { $bgClass = 'bg-green'; $icon = '✅'; }
        if($notif->tipe == 'warning') { $bgClass = 'bg-red'; $icon = '⚠️'; }
        @endphp

        <div class="notif-full-item {{ $notif->is_read ? '' : 'unread' }}">
            <div class="notif-icon {{ $bgClass }}">{{ $icon }}</div>
            <div class="notif-full-content">
                <div class="flex-between" style="margin-bottom: 5px;">
                    <strong>{{ $notif->judul }}</strong>
                    <span class="notif-time">{{ $notif->created_at->format('d M Y, H:i') }}</span>
                </div>
                <p>{{ $notif->pesan }}</p>

                @if($notif->url)
                <a href="{{ route('admin.notifikasi.read', $notif->id) }}" class="text-blue mt-5"
                    style="display:inline-block; font-size:13px; font-weight:600; text-decoration:none;">Lihat Detail
                    ➔</a>
                @endif
            </div>
        </div>
        @empty
        <div style="padding: 50px; text-align: center; color: #888;">
            <div style="font-size: 40px; margin-bottom: 10px;">📭</div>
            <p>Belum ada riwayat notifikasi sistem.</p>
        </div>
        @endforelse
    </div>

    <div style="padding: 15px 20px; border-top: 1px solid #eee;">
        {{ $notifikasi->links('pagination::simple-tailwind') }}
    </div>
</div>
@endsection