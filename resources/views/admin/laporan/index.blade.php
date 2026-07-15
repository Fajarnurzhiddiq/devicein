@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/laporan.css') }}">
@endpush

@section('content')
<div class="page-header flex-between">
    <div>
        <h1>Laporan Penjualan</h1>
        <p>Analisis performa penjualan, omzet, dan tren transaksi.</p>
    </div>
    <div class="header-actions">
        <button class="btn-outline-filter"><span class="icon">📅</span> Rentang Tanggal</button>
        <button class="btn-black"><span class="icon">📥</span> Export Laporan</button>
    </div>
</div>

<div class="filter-pills-container mt-20">
    <span class="filter-label">FILTER TAMPILAN:</span>
    <button class="filter-pill active">Hari Ini</button>
    <button class="filter-pill">Minggu Ini</button>
    <button class="filter-pill">Bulan Ini</button>
    <button class="filter-pill">Custom ☶</button>
</div>

<div class="report-metrics-grid mt-20">
    <div class="report-card">
        <div class="rc-title">TOTAL OMZET ⓘ</div>
        <div class="rc-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        <div class="rc-trend text-green">↗ +12.5% <span class="text-muted">vs periode lalu</span></div>
        <div class="rc-bg-icon">💰</div>
    </div>
    <div class="report-card">
        <div class="rc-title">TOTAL TRANSAKSI</div>
        <div class="rc-value">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
        <div class="rc-trend text-green">↗ +8.2% <span class="text-muted">vs periode lalu</span></div>
        <div class="rc-bg-icon">🧾</div>
    </div>
    <div class="report-card">
        <div class="rc-title">RATA-RATA TRANSAKSI</div>
        <div class="rc-value">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
        <div class="rc-trend text-red">↘ -2.1% <span class="text-muted">vs periode lalu</span></div>
        <div class="rc-bg-icon">📊</div>
    </div>
    <div class="report-card card-black">
        <div class="rc-title text-light">TARGET PENCAPAIAN</div>
        <div class="rc-value text-white">{{ number_format($persentaseTarget, 1) }}%</div>
        <div class="progress-container">
            <div class="progress-bar" @style(['width: ' . min($persentaseTarget, 100) . ' %'])></div>
        </div>
        <div class="rc-trend text-light">Sisa Rp {{ number_format($sisaTarget > 0 ? $sisaTarget : 0, 0, ',', '.') }}
            menuju target kuartal</div>
    </div>
</div>

<div class="middle-grid mt-20">
    <div class="detail-card">
        <div class="flex-between mb-20">
            <h2 class="card-title" style="margin:0; border:none; padding:0;">Tren Penjualan</h2>
            <button class="btn-action">⋯</button>
        </div>
        <div class="chart-container" style="position: relative; height:300px; width:100%;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="detail-card">
        <div class="flex-between mb-20 pb-15" style="border-bottom: 1px solid #eee;">
            <h2 class="card-title" style="margin:0; border:none; padding:0;">Produk Terlaris</h2>
            <a href="#" class="text-red" style="text-decoration:none; font-size:13px; font-weight:600;">Lihat Semua</a>
        </div>
        <div class="top-products-list">
            @forelse($produkTerlaris as $item)
            <div class="top-product-item">
                <div class="tp-left">
                    <div class="tp-img-box">
                        <img src="{{ asset('images/products/' . ($item->produk->gambar_produk ?? 'default_product.jpg')) }}"
                            alt="IMG">
                    </div>
                    <div class="tp-info">
                        <strong>{{ $item->produk->nama ?? 'Produk Terhapus' }}</strong>
                        <span>{{ $item->total_terjual }} Terjual</span>
                    </div>
                </div>
                <div class="tp-right">
                    <strong>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</strong>
                </div>
            </div>
            @empty
            <p class="text-muted text-center mt-20">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="detail-card mt-20" style="padding: 0;">
    <div class="table-header-custom flex-between" style="padding: 20px;">
        <h2 class="card-title" style="margin:0; border:none; padding:0;">Rincian Transaksi Terbaru</h2>
        <div class="search-box-pesanan" style="width: 250px;">
            <span class="icon-search">🔍</span>
            <input type="text" placeholder="Cari No. Order...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table laporan-table">
            <thead>
                <tr>
                    <th>NO. ORDER</th>
                    <th>TANGGAL</th>
                    <th>PELANGGAN</th>
                    <th>STATUS</th>
                    <th>TOTAL NOMINAL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiTerbaru as $trx)
                <tr>
                    <td><strong>ORD-{{ \Carbon\Carbon::parse($trx->dibuat_pada)->format('Y') }}-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</strong>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($trx->dibuat_pada)->format('d M Y, H:i') }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="user-avatar-initial" style="width:28px; height:28px; font-size:11px;">
                                {{ strtoupper(substr($trx->pengguna->name ?? 'U', 0, 2)) }}
                            </div>
                            {{ $trx->pengguna->name ?? 'Guest' }}
                        </div>
                    </td>
                    <td>
                        @php
                        $bdg = 'badge-secondary-light';
                        if($trx->status_pesanan == 'Selesai') $bdg = 'badge-success-light';
                        if($trx->status_pesanan == 'Diproses' || $trx->status_pesanan == 'Dibayar') $bdg =
                        'badge-warning-light';
                        if($trx->status_pesanan == 'Dibatalkan') $bdg = 'badge-danger-light';
                        @endphp
                        <span class="badge {{ $bdg }}">{{ $trx->status_pesanan }}</span>
                    </td>
                    <td><strong>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong></td>
                    <td><a href="{{ route('admin.pesanan.show', $trx->id) }}" class="text-blue"
                            style="text-decoration:none; font-weight:bold;">Lihat</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper" style="padding: 15px 20px; border-top: 1px solid #eee;">
        {{ $transaksiTerbaru->links('pagination::simple-tailwind') }}
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div id="chartDataContainer" data-labels="{{ json_encode($grafikTanggal) }}"
    data-pendapatan="{{ json_encode($grafikPendapatan) }}" style="display: none;">
</div>

<script src="{{ asset('js/admin/laporan.js') }}"></script>
@endpush