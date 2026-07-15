@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
<link rel="stylesheet" href="{{ asset('css/detail_kategori.css') }}">
@endpush

@section('content')
<main class="detail-kategori-container" style="display: block;">
    <div class="search-header" style="margin-bottom: 30px; text-align: center;">
        <h2>Hasil Pencarian untuk: <span class="text-red">"{{ $keyword }}"</span></h2>
        <p style="color: #666; margin-top: 10px;">Ditemukan {{ $hasilPencarian->count() }} produk</p>
    </div>

    <div class="detail-grid">
        @forelse($hasilPencarian as $produk)
        <div class="product-card">

            <a href="{{ route('produk.detail', $produk->id) }}" class="product-main-link">
                <div class="product-image-box">
                    <img src="{{ asset('images/products/' . $produk->gambar_produk) }}" alt="{{ $produk->nama }}">
                </div>

                <div class="product-info">
                    <h4>{{ $produk->nama }}</h4>
                    <p class="price">IDR {{ number_format($produk->harga, 0, ',', '.') }}</p>
                </div>
            </a>

            <div class="product-options">
                <img src="{{ asset('images/dots.png') }}" alt="Options" class="icon-dots btn-options">

                <div class="options-popup hidden">

                    <form action="{{ route('keranjang.tambah') }}" method="POST" style="margin: 0; padding: 0;">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id }}">
                        <input type="hidden" name="jumlah" value="1">

                        <button type="submit" class="popup-item"
                            style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; font-family: inherit;">
                            <img src="{{ asset('images/cart.png') }}" alt="Keranjang"> Keranjang
                        </button>
                    </form>

                    <button type="button" class="popup-item btn-wishlist-toggle" data-id="{{ $produk->id }}"
                        onclick="toggleWishlist(this)"
                        style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; font-family: inherit;">
                        <img src="{{ asset('images/love.png') }}" alt="Wishlist" class="wishlist-icon">
                        <span class="wishlist-text">Wishlist</span>
                    </button>
                    <button type="button" class="popup-item" data-nama="{{ $produk->nama }}"
                        data-url="{{ route('produk.detail', $produk->id) }}" onclick="bagikanProduk(this)"
                        style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; font-family: inherit;">
                        <img src="{{ asset('images/share.png') }}" alt="Share"> Share
                    </button>
                </div>
            </div>

        </div>
        @empty
        <div class="empty-state"
            style="grid-column: 1 / -1; padding: 60px; text-align: center; background: #f9f9f9; border-radius: 10px;">
            <img src="{{ asset('images/icons/search.png') }}" alt="Not Found"
                style="height: 50px; opacity: 0.3; margin-bottom: 20px;">
            <h3 style="color: #333;">Produk tidak ditemukan</h3>
            <p style="color: #666;">Coba gunakan kata kunci lain yang lebih umum.</p>
        </div>
        @endforelse
    </div>

</main>
@endsection

@push('scripts')
<script src="{{ asset('js/detail_kategori.js') }}"></script>
@endpush