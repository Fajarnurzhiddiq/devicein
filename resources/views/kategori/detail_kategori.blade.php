@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
<link rel="stylesheet" href="{{ asset('css/detail_kategori.css') }}"> @endpush

@section('content')
<main class="detail-kategori-container">

    <aside class="sidebar-sort">
        <h3 class="sort-title">Urutkan ↕</h3>
        <hr class="sort-divider">
        <ul class="sort-list">
            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'termahal']) }}"
                    class="{{ request('sort') == 'termahal' ? 'active' : '' }}">Termahal</a></li>
            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'termurah']) }}"
                    class="{{ request('sort') == 'termurah' ? 'active' : '' }}">Termurah</a></li>
            <li><a href="#" onclick="alert('Fitur Terlaris segera hadir!')">Terlaris</a></li>
            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'terbaru']) }}"
                    class="{{ request('sort') == 'terbaru' ? 'active' : '' }}">Terbaru</a></li>
        </ul>
    </aside>

    <section class="main-content">

        <div class="brand-filter-container">
            <a href="{{ request()->fullUrlWithQuery(['merek' => null]) }}"
                class="brand-btn {{ !request('merek') ? 'active-red' : '' }}">SEMUA</a>

            @foreach($daftarMerek as $merek)
            <a href="{{ request()->fullUrlWithQuery(['merek' => $merek]) }}"
                class="brand-btn {{ request('merek') == $merek ? 'active-red' : '' }}">
                {{ $merek }}
            </a>
            @endforeach
        </div>

        <h2 style="margin-bottom: 20px; font-size: 20px;">Kategori: <span
                class="text-red">{{ strtoupper($kategori) }}</span></h2>

        <div class="detail-grid">
            @forelse($produkKategori as $produk)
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
            <div class="empty-state">
                <p>Maaf, produk untuk filter ini belum tersedia.</p>
            </div>
            @endforelse
        </div>

    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/detail_kategori.js') }}"></script>
@endpush