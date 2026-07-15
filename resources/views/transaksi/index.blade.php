@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
@endpush

@section('content')
<main class="transaksi-container">
    <h2 class="page-title">Riwayat Transaksi</h2>

    <div class="transaksi-list">
        @forelse($riwayat as $trx)
        @php
        $firstItem = $trx->detailPesanan->first();
        $sisaItem = $trx->detailPesanan->count() - 1;
        @endphp

        <a href="{{ route('transaksi.detail', $trx->id) }}" class="trx-card" title="Lihat Detail Transaksi"
            style="text-decoration: none; color: inherit;">

            <div class="trx-left">
                <div class="trx-image-box">
                    @if($firstItem && $firstItem->produk)
                    <img src="{{ asset('images/products/' . $firstItem->produk->gambar_produk) }}"
                        alt="{{ $firstItem->nama }}">
                    @else
                    <img src="{{ asset('images/placeholder.png') }}" alt="Produk">
                    @endif
                </div>

                <div class="trx-info">
                    <h3 class="trx-product-name">
                        {{ $firstItem ? strtoupper($firstItem->nama) : 'PRODUK TIDAK DITEMUKAN' }}
                    </h3>
                    <p class="trx-price">IDR {{ number_format($trx->total_harga, 0, ',', '.') }}</p>

                    @if($sisaItem > 0)
                    <span class="trx-more-items">+{{ $sisaItem }} produk lainnya</span>
                    @endif
                </div>
            </div>

            <div class="trx-right">
                <p class="trx-date">{{ \Carbon\Carbon::parse($trx->dibuat_pada)->translatedFormat('j F Y') }}</p>

                <span class="trx-badge badge-{{ strtolower(str_replace(' ', '-', $trx->status_pesanan)) }}">
                    {{ $trx->status_pesanan }}
                </span>
            </div>

        </a> @empty
        <div class="empty-state">
            <p>Belum ada riwayat transaksi.</p>
            <a href="{{ route('kategori.index') }}" class="btn-merah-solid">Belanja Sekarang</a>
        </div>
        @endforelse
    </div>
</main>
@endsection