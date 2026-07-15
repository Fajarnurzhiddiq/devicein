@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')
<main class="cart-container">

    @if($keranjang->count() > 0)

    <h2 class="cart-title">Keranjang saya</h2>

    <div class="cart-select-all">
        <input type="checkbox" id="selectAll">
        <label for="selectAll">Pilih semua</label>
    </div>

    <div class="cart-items-wrapper">
        @foreach($keranjang as $item)
        @if($item->produk)
        <div class="cart-card">
            <div class="cart-checkbox">
                <input type="checkbox" class="item-checkbox" data-harga="{{ $item->produk->harga }}"
                    data-id="{{ $item->id }}">
            </div>

            <div class="cart-image">
                <img src="{{ asset('images/products/' . $item->produk->gambar_produk) }}"
                    alt="{{ $item->produk->nama }}">
            </div>

            <div class="cart-info">
                <h3 class="cart-product-name">{{ strtoupper($item->produk->nama) }}</h3>
                <p class="cart-product-price">IDR {{ number_format($item->produk->harga, 0, ',', '.') }}</p>
            </div>

            <div class="cart-actions">
                <form id="form-hapus-{{ $item->id }}" action="{{ route('keranjang.hapus', $item->id) }}" method="POST"
                    style="margin: 0; padding: 0;">
                    @csrf
                    <button type="button" class="btn-delete-item" title="Hapus"
                        onclick="showConfirmDelete('form-hapus-{{ $item->id }}')">
                        <img src="{{ asset('images/sampah.png') }}" alt="Hapus">
                    </button>
                </form>

                <div class="qty-selector">
                    <button type="button" class="btn-min">-</button>
                    <input type="number" class="qty-input" value="{{ $item->jumlah }}" min="1"
                        max="{{ $item->produk->stok }}" readonly>
                    <button type="button" class="btn-plus">+</button>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>

    @else
    <div class="empty-cart-container">
        <h2>Keranjang Anda masih kosong.</h2>
        <p>Yuk, cari gadget impianmu sekarang!</p>
        <a href="{{ route('kategori.index') }}" class="btn-belanja">Belanja Sekarang</a>
    </div>
    @endif

</main>

<div id="modalConfirmDelete" class="modal-overlay hidden">
    <div class="modal-box" style="text-align: center; max-width: 400px;">
        <div style="font-size: 40px; margin-bottom: 10px; color: #ff0000;">🗑️</div>
        <h3 class="modal-title" style="margin-bottom: 10px; font-size: 20px; font-weight: bold;">Hapus Produk?</h3>
        <p style="color: #555; font-size: 15px; margin-bottom: 25px;">Apakah Anda yakin ingin menghapus produk ini dari
            keranjang?</p>

        <div class="modal-actions" style="display: flex; justify-content: center; gap: 15px;">
            <button type="button" class="btn-batal" onclick="closeModal('modalConfirmDelete')">Batal</button>
            <button type="button" class="btn-simpan" onclick="executeDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>

@if($keranjang->count() > 0)
<div class="cart-bottom-bar">
    <div class="cart-bottom-content">
        <div class="total-info">
            <p class="total-label">Total Harga</p>
            <h2 class="total-price" id="displayTotalHarga">IDR 0</h2>
        </div>
        <button class="btn-checkout" id="btnCheckout" disabled>Checkout</button>
    </div>
</div>
@endif

<form id="formCheckout" action="{{ route('checkout.proses') }}" method="POST" style="display: none;">
    @csrf
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/keranjang.js') }}"></script>
@endpush