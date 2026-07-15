@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')
<main class="kategori-main">

    @foreach($daftarKategori as $namaKategori)
    <section class="kategori-section">

        <div class="kategori-header">
            <div class="kategori-badge">
                {{ strtoupper($namaKategori) }}
            </div>
            <div class="kategori-line"></div>
        </div>

        <div class="kategori-grid">

            @forelse($dataKategori[$namaKategori] as $produk)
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
            <div class="product-card">
                <div class="product-image-box">
                    <span style="color: #999; font-size:12px;">Belum ada produk</span>
                </div>
                <div class="product-info">
                    <h4>Contoh Produk</h4>
                    <p class="price">IDR 0</p>
                </div>
            </div>
            @endforelse

            <a href="{{ route('kategori.detail', $namaKategori) }}" class="detail-card">
                <div class="detail-content">
                    <span>Lihat<br>Detail</span>
                    <span class="arrow-right">➔</span>
                </div>
            </a>

        </div>
    </section>
    @endforeach

</main>
@endsection

@push('scripts')
<script src="{{ asset('js/kategori.js') }}"></script>
@endpush