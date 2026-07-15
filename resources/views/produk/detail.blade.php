@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/detail_produk.css') }}">
@endpush

@section('content')
<main class="detail-container">

    <div class="breadcrumb">
        <p>Kategori : <a href="{{ route('kategori.detail', $produk->kategori) }}"
                class="text-red">{{ $produk->kategori }}</a></p>
    </div>

    <section class="product-top">
        <div class="product-image-large">
            <img src="{{ asset('images/products/' . $produk->gambar_produk) }}" alt="{{ $produk->nama }}">
        </div>

        <div class="product-specs">
            <h1>{{ $produk->nama }}</h1>
            <h3 class="text-red title-specs">Spesifikasi</h3>
            <div class="specs-content">
                {!! nl2br(e($produk->spesifikasi)) !!}
            </div>
        </div>
    </section>

    <section class="product-desc">
        <h3 class="text-red title-desc">Deskripsi</h3>
        <p>{!! nl2br(e($produk->deskripsi)) !!}</p>
    </section>

    <section class="product-action-bar">
        <div class="action-info">
            <span>Stok : <strong class="text-red" id="stok-maksimal">{{ $produk->stok }}</strong></span>
            <span>Terjual : <strong class="text-red">10</strong></span>
            <span>Ulasan : <strong class="text-red">5.0 ★</strong></span>
        </div>

        <form action="{{ route('keranjang.tambah') }}" method="POST" class="action-controls">
            @csrf
            <input type="hidden" name="id_produk" value="{{ $produk->id }}">

            <div class="qty-selector">
                <button type="button" id="btn-min">-</button>
                <input type="number" name="jumlah" id="qty-input" value="1" min="1" max="{{ $produk->stok }}" readonly>
                <button type="button" id="btn-plus">+</button>
            </div>

            <div class="price-display">
                IDR {{ number_format($produk->harga, 0, ',', '.') }}
            </div>

            <div class="action-buttons">
                <button type="submit" class="btn-beli" formaction="{{ route('beli.langsung') }}">Beli Langsung</button>

                <button type="submit" class="btn-keranjang">Keranjang</button>
            </div>
        </form>
    </section>

    <div class="other-products">
        <a href="{{ route('kategori.index') }}" class="btn-cari-lainnya">
            Cari Produk Lainnya ➔
        </a>
    </div>

</main>
@endsection

@push('scripts')
<script src="{{ asset('js/detail_produk.js') }}"></script>
@endpush