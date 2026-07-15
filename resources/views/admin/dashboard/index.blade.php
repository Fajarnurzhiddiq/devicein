@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Pusat Komando</h1>
    <p>Ringkasan performa toko dan aktivitas terbaru.</p>
</div>

<div class="metric-grid">
    <div class="metric-card">
        <h3>PENDAPATAN HARI INI</h3>
        <div class="metric-value">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
    </div>
    <div class="metric-card">
        <h3>PENDAPATAN BULAN INI</h3>
        <div class="metric-value">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
    </div>
    <div class="metric-card">
        <h3>PESANAN PENDING <span class="alert-icon" style="color: #f39c12;">⏳</span></h3>
        <div class="metric-value">{{ $pesananPending }}</div>
        <div class="metric-desc">Butuh proses segera</div>
    </div>
    <div class="metric-card {{ $stokMenipisCount > 0 ? 'alert-card' : '' }}">
        <h3 class="{{ $stokMenipisCount > 0 ? 'text-red' : '' }}">PRODUK HAMPIR HABIS <span class="alert-icon">⚠️</span>
        </h3>
        <div class="metric-value {{ $stokMenipisCount > 0 ? 'text-red' : '' }}">{{ $stokMenipisCount }}</div>
        <div class="metric-desc {{ $stokMenipisCount > 0 ? 'text-red' : '' }}">Stok < 5 unit</div>
        </div>
    </div>

    <div class="dashboard-content-grid">

        <div class="grid-left">
            <div class="content-card">
                <div class="card-header">
                    <h2>Grafik Penjualan</h2>
                    <button class="btn-outline-sm">Tahun Ini</button>
                </div>
                <div class="chart-area" style="height: 300px; position: relative;">
                    <canvas id="salesChart" data-labels='{{ json_encode($labelGrafikBulan) }}'
                        data-values='{{ json_encode($dataGrafikPendapatan) }}'>
                    </canvas>
                </div>
            </div>

            <div class="content-card mt-20">
                <div class="card-header">
                    <h2>Pesanan Terbaru</h2>
                    <a href="{{ route('admin.pesanan.index') }}" class="link-sm">Lihat Semua</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesananTerbaru as $pesanan)
                        <tr>
                            <td><strong>#ORD-{{ str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $pesanan->pengguna->name ?? 'User Dihapus' }}</td>

                            <td>{{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('d M Y, H:i') }}</td>

                            <td>
                                @php
                                $badgeClass = 'badge-pending';
                                // Panggil menggunakan 'status_pesanan'
                                if($pesanan->status_pesanan == 'Selesai') $badgeClass = 'badge-success';
                                if($pesanan->status_pesanan == 'Dibatalkan') $badgeClass = 'badge-danger';
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $pesanan->status_pesanan }}</span>
                            </td>
                            <td><strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #888;">Belum ada pesanan terbaru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid-right">
            <div class="content-card">
                <h2>Distribusi Kategori</h2>
                <div class="chart-area" style="height: 250px; position: relative; margin-top: 15px;">
                    <canvas id="categoryChart" data-labels='{{ json_encode($labelKategori) }}'
                        data-values='{{ json_encode($dataKategori) }}'>
                    </canvas>
                </div>
            </div>

            <div class="content-card mt-20">
                <div class="card-header">
                    <h2>Stok Menipis
                        @if($stokMenipisCount > 0)
                        <span class="badge-red-circle"
                            style="background: #e74c3c; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; margin-left: 5px;">{{ $stokMenipisCount }}</span>
                        @endif
                    </h2>
                </div>
                <div class="stock-list">
                    @forelse($produkStokMenipis as $item)
                    <div class="stock-item"
                        style="display: flex; align-items: center; gap: 15px; padding: 12px 0; border-bottom: 1px solid #f6f7f8;">

                        <div class="stock-img-container">
                            <img src="{{ asset('images/products/' . ($item->gambar_produk ?? 'default_product.jpg')) }}"
                                alt="IMG" class="stock-product-img">
                        </div>

                        <div class="stock-info" style="flex: 1;">
                            <h4 style="margin: 0; font-size: 14px; color: #111;">
                                {{ \Illuminate\Support\Str::limit($item->nama, 20, '...') }}
                            </h4>
                            <p style="margin: 3px 0 0 0; font-size: 12px; color: #888;">SKU: PRD-{{ $item->id }}</p>
                        </div>

                        <div class="stock-qty text-red" style="text-align: right;">
                            <strong style="color: #e74c3c; font-size: 16px;">{{ $item->stok }}</strong>
                            <br>
                            <span style="font-size:11px; color:#666;">Sisa Stok</span>
                        </div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #888; padding: 20px 0;">Semua stok produk aman.</p>
                    @endforelse
                </div>

                <a href="{{ route('admin.produk.index', ['stok' => 'menipis']) }}" class="btn-outline-full mt-15"
                    style="text-decoration: none; text-align: center; display: block;">
                    Lihat Semua Stok Menipis
                </a>
            </div>
        </div>

    </div>
    @endsection

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/admin/dashboard.js') }}"></script>
    @endpush