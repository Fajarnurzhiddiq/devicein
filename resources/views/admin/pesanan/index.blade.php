@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/pesanan.css') }}">
@endpush

@section('content')
<div class="page-header flex-between">
    <div>
        <h1>Manajemen Pesanan</h1>
        <p>Kelola dan pantau seluruh transaksi pelanggan.</p>
    </div>
    <button class="btn-black">
        <span class="icon">📥</span> Ekspor Laporan
    </button>
</div>

<div class="status-grid">
    <div class="status-card">
        <div class="status-title">PENDING <span>⏱️</span></div>
        <div class="status-number">{{ $metrik['pending'] }}</div>
    </div>
    <div class="status-card">
        <div class="status-title text-blue">DIBAYAR <span>💳</span></div>
        <div class="status-number">{{ $metrik['dibayar'] }}</div>
    </div>
    <div class="status-card">
        <div class="status-title text-yellow">DIPROSES <span>📦</span></div>
        <div class="status-number">{{ $metrik['diproses'] }}</div>
    </div>
    <div class="status-card">
        <div class="status-title text-purple">DIKIRIM <span>🚚</span></div>
        <div class="status-number">{{ $metrik['dikirim'] }}</div>
    </div>
    <div class="status-card">
        <div class="status-title text-green">SELESAI <span>✅</span></div>
        <div class="status-number">{{ $metrik['selesai'] }}</div>
    </div>
    <div class="status-card alert-bg">
        <div class="status-title text-red">DIBATALKAN <span>❌</span></div>
        <div class="status-number text-red">{{ $metrik['dibatalkan'] }}</div>
    </div>
</div>

<div class="table-container mt-20">
    <div class="filter-bar">
        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="filter-form-pesanan">
            <div class="filter-left">
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="semua">Semua Status</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Dibayar" {{ request('status') == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Dikirim" {{ request('status') == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan
                    </option>
                </select>

                <select name="waktu" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Waktu</option>
                    <option value="7_hari" {{ request('waktu') == '7_hari' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30_hari" {{ request('waktu') == '30_hari' ? 'selected' : '' }}>30 Hari Terakhir
                    </option>
                </select>
            </div>

            <div class="search-box-pesanan">
                <span class="icon-search">🔍</span>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari Invoice, Pelanggan...">
            </div>
        </form>
    </div>

    <table class="admin-table pesanan-table">
        <thead>
            <tr>
                <th>INVOICE #</th>
                <th>TANGGAL</th>
                <th>PELANGGAN</th>
                <th>TOTAL</th>
                <th>PEMBAYARAN</th>
                <th>PENGIRIMAN</th>
                <th style="text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $item)
            <tr>
                <td>
                    <strong>INV-{{ \Carbon\Carbon::parse($item->dibuat_pada)->format('Ym') }}-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</strong>
                </td>
                <td>{{ \Carbon\Carbon::parse($item->dibuat_pada)->format('d M, H:i') }}</td>
                <td>{{ $item->pengguna->name ?? 'User Dihapus' }}</td>
                <td><strong>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>

                <td>
                    @php
                    // Logika warna badge sederhana berdasarkan status utama
                    $badgePay = 'badge-pending'; $textPay = 'Pending';
                    if(in_array($item->status_pesanan, ['Dibayar', 'Diproses', 'Dikirim', 'Selesai'])) {
                    $badgePay = 'badge-success-light'; $textPay = 'Lunas';
                    } elseif ($item->status_pesanan == 'Dibatalkan') {
                    $badgePay = 'badge-danger-light'; $textPay = 'Gagal';
                    }
                    @endphp
                    <span class="badge {{ $badgePay }}">{{ $textPay }}</span>
                    <div class="sub-text">{{ $item->metode_pembayaran }}</div>
                </td>

                <td>
                    @php
                    $badgeShip = 'badge-secondary-light';
                    if($item->status_pesanan == 'Diproses') $badgeShip = 'badge-warning-light';
                    if($item->status_pesanan == 'Dikirim') $badgeShip = 'badge-purple-light';
                    if($item->status_pesanan == 'Selesai') $badgeShip = 'badge-success-light';
                    if($item->status_pesanan == 'Dibatalkan') $badgeShip = 'badge-danger-light';
                    @endphp
                    <span class="badge {{ $badgeShip }}"><span class="dot"></span> {{ $item->status_pesanan }}</span>
                </td>

                <td style="text-align: right;">
                    <a href="{{ route('admin.pesanan.show', $item->id) }}" class="btn-outline-sm">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px 0; color: #888;">Belum ada data pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrapper">
        <div class="pagination-info">
            Menampilkan {{ $pesanan->firstItem() ?? 0 }}-{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }}
            pesanan
        </div>
        <div class="pagination-controls">
            {{ $pesanan->appends(request()->query())->links('pagination::simple-tailwind') }}
        </div>
    </div>
</div>
@endsection