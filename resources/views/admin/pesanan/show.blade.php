@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/show.css') }}">
@endpush

@section('content')
<div class="page-header flex-between">
    <div>
        <a href="{{ route('admin.pesanan.index') }}" class="link-back">← Kembali ke Daftar Pesanan</a>
        <h1 class="page-title">Detail Pesanan
            #INV-{{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('Ym') }}-{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}
        </h1>
        <p class="page-subtitle">{{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('d F Y, H:i') }} WIB</p>
    </div>
    <button type="button" class="btn-outline-filter" onclick="window.print()">
        <span class="icon">🖨️</span> Cetak Invoice
    </button>
</div>

<div class="pesanan-detail-grid">
    <div class="grid-left">
        <div class="detail-card">
            <h2 class="card-title">Daftar Produk yang Dipesan</h2>

            <div class="table-responsive">
                <table class="admin-table detail-item-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan->detailPesanan as $item)
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <img src="{{ asset('images/products/' . ($item->produk->gambar_produk ?? 'default_product.jpg')) }}"
                                        alt="Produk" class="product-img-detail">
                                    <div class="product-info">
                                        <strong>{{ $item->nama ?? $item->produk->nama ?? 'Produk Dihapus' }}</strong>
                                        <span class="text-muted">Kategori: {{ $item->produk->kategori ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}x</td>
                            <td style="text-align: right;"><strong>Rp
                                    {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-20 text-muted">Detail item tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @php
            // 1. Tentukan tarif ongkir berdasarkan string metode_pengiriman dari database
            $biayaPengiriman = 0;
            $metode = $pesanan->metode_pengiriman;

            if ($metode == 'Standard') {
            $biayaPengiriman = 25000;
            } elseif ($metode == 'Express') {
            $biayaPengiriman = 50000;
            }
            // Jika "Gratis Ongkir" atau null, nilainya tetap 0

            // 2. Hitung subtotal produk murni (harga item x jumlah)
            $subtotalProduk = $pesanan->detailPesanan->sum(function($item) {
            return $item->harga * $item->jumlah;
            });
            @endphp

            <div class="order-summary-box">
                <div class="summary-row">
                    <span class="summary-label">Subtotal Produk</span>
                    <span class="summary-value">Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Biaya Pengiriman ({{ $metode ?? 'Gratis Ongkir' }})</span>
                    <span class="summary-value">Rp {{ number_format($biayaPengiriman, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total-row">
                    <span class="summary-label">Total Pembayaran</span>
                    <span class="summary-value text-blue">Rp
                        {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid-right">

        <div class="detail-card control-card">
            <h2 class="card-title">Update Status Pesanan</h2>

            <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-15">
                    <label class="form-label">Status Saat Ini</label>
                    <select name="status_pesanan" class="form-control select-status">
                        <option value="Pending" {{ $pesanan->status_pesanan == 'Pending' ? 'selected' : '' }}>⏳ Pending
                        </option>
                        <option value="Dibayar" {{ $pesanan->status_pesanan == 'Dibayar' ? 'selected' : '' }}>💳 Dibayar
                        </option>
                        <option value="Diproses" {{ $pesanan->status_pesanan == 'Diproses' ? 'selected' : '' }}>📦
                            Diproses</option>
                        <option value="Dikirim" {{ $pesanan->status_pesanan == 'Dikirim' ? 'selected' : '' }}>🚚 Dikirim
                        </option>
                        <option value="Selesai" {{ $pesanan->status_pesanan == 'Selesai' ? 'selected' : '' }}>✅ Selesai
                        </option>
                        <option value="Dibatalkan" {{ $pesanan->status_pesanan == 'Dibatalkan' ? 'selected' : '' }}>❌
                            Dibatalkan</option>
                    </select>
                </div>

                <div class="form-group mb-20">
                    <label class="form-label">Nomor Resi (Jika Dikirim)</label>
                    <input type="text" name="no_resi" class="form-control input-resi"
                        placeholder="Masukkan resi kurir..." value="{{ $pesanan->no_resi ?? '' }}">
                </div>

                <button type="submit" class="btn-black btn-full">Simpan Perubahan</button>
            </form>
        </div>

        <div class="detail-card mt-20">
            <h2 class="card-title">Informasi Pelanggan</h2>

            <div class="info-list">
                <div class="info-item">
                    <span class="info-icon">👤</span>
                    <div class="info-content">
                        <span class="info-label">Nama Pelanggan</span>
                        <strong class="info-value">{{ $pesanan->pengguna->name ?? 'User Dihapus' }}</strong>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">💳</span>
                    <div class="info-content">
                        <span class="info-label">Metode Pembayaran</span>
                        <strong class="info-value">{{ $pesanan->metode_pembayaran }}</strong>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">🚚</span>
                    <div class="info-content">
                        <span class="info-label">Metode Pengiriman</span>
                        <strong class="info-value">{{ $pesanan->metode_pengiriman ?? 'Kurir Reguler' }}</strong>
                    </div>
                </div>

                <div class="info-item address-item border-none">
                    <span class="info-icon">📍</span>
                    <div class="info-content">
                        <span class="info-label">Alamat Pengiriman
                            @if($pesanan->alamat)
                            <span
                                style="background: #eee; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 5px; color: #555;">{{ $pesanan->alamat->label }}</span>
                            @endif
                        </span>

                        <p class="info-value address-text">
                            @if($pesanan->alamat)
                            <strong>Penerima: {{ $pesanan->alamat->penerima }}</strong>
                            ({{ $pesanan->alamat->telepon }})<br>
                            {{ $pesanan->alamat->alamat_lengkap }}<br>
                            Kota {{ $pesanan->alamat->kota }}, Kode Pos: {{ $pesanan->alamat->kode_pos }}
                            @else
                            <span style="color: red;">Data alamat tidak ditemukan (ID:
                                {{ $pesanan->id_alamat }}).</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection