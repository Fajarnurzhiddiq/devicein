@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
@endpush

@section('content')
<main class="transaksi-container">

    <a href="{{ route('transaksi.index') }}" class="btn-back">
        &larr; Kembali ke Riwayat
    </a>

    <div class="detail-header-card">
        <div>
            <h2 class="detail-title">Detail Pesanan</h2>
            <p class="detail-invoice">No. Pesanan: <strong>DEV-IN-{{ $pesanan->id }}</strong></p>
            <p class="detail-date">Tanggal:
                {{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->translatedFormat('j F Y, H:i') }} WIB
            </p>
        </div>
        <div>
            <span class="trx-badge badge-{{ strtolower(str_replace(' ', '-', $pesanan->status_pesanan)) }}"
                style="font-size: 16px; padding: 10px 25px;">
                {{ $pesanan->status_pesanan }}
            </span>
        </div>
    </div>

    <div class="checkout-grid" style="margin-top: 25px;">
        <div class="checkout-left">

            <h3 class="section-title" style="margin-top: 0;">Daftar Produk</h3>
            <div class="checkout-card">
                @foreach($pesanan->detailPesanan as $item)
                <div class="checkout-product-item"
                    style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                    @if($item->produk)
                    <img src="{{ asset('images/products/' . $item->produk->gambar_produk) }}" alt="Produk"
                        class="product-img">
                    @else
                    <img src="{{ asset('images/placeholder.png') }}" alt="Produk" class="product-img">
                    @endif

                    <div class="product-info">
                        <h4 class="product-name text-red">{{ strtoupper($item->nama) }}</h4>
                        <p class="product-price">IDR {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p style="font-size: 13px; color: #666; margin-top: 5px;">{{ $item->jumlah }} x IDR
                            {{ number_format($item->harga, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="product-qty">
                        <p style="font-weight: bold;">Total: IDR
                            {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <h3 class="section-title">Alamat Pengiriman</h3>
            <div class="checkout-card">
                @if($pesanan->alamat)
                <p style="font-weight: bold; font-size: 15px;">{{ $pesanan->alamat->penerima }}</p>
                <p style="color: #555; font-size: 14px; margin-top: 5px;">{{ $pesanan->alamat->telepon }}</p>
                <p style="color: #555; font-size: 14px; margin-top: 5px; line-height: 1.5;">
                    {{ $pesanan->alamat->alamat_lengkap }}, {{ $pesanan->alamat->kota }},
                    {{ $pesanan->alamat->kode_pos }}
                </p>
                @else
                <p style="color: #ff0000;">Data alamat tidak ditemukan.</p>
                @endif
            </div>
        </div>

        <div class="checkout-right">
            <div class="summary-card">
                <h3 class="summary-title text-red">Rincian Pembayaran</h3>

                <div class="summary-row" style="margin-bottom: 20px;">
                    <span style="color: #666;">Metode Pembayaran</span>
                    <strong style="color: #000;">{{ $pesanan->metode_pembayaran }}</strong>
                </div>

                <div class="summary-row" style="margin-bottom: 20px;">
                    <span style="color: #666;">Kurir Pengiriman</span>
                    <strong style="color: #000;">{{ $pesanan->metode_pengiriman }}</strong>
                </div>

                <hr class="summary-divider">

                <div class="summary-row total-row" style="margin-top: 20px;">
                    <span>Total Pembayaran</span>
                    <span class="text-red"
                        style="font-size: 20px;">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>

                @if($pesanan->status_pesanan == 'Selesai')
                <button class="btn-merah-solid" style="width: 100%; margin-top: 15px;" onclick="window.print()">Cetak
                    Invoice</button>
                @endif
            </div>
        </div>
    </div>

</main>
@endsection