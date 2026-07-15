@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/wishlist.css') }}">
@endpush

@section('content')
<main class="wishlist-container">
    <h2 class="page-title">Wishlist Saya</h2>

    @if($wishlists->isEmpty())
    <div class="empty-state text-center" style="margin-top: 50px;">
        <img src="{{ asset('images/love.png') }}" alt="Kosong"
            style="height: 100px; opacity: 0.5; margin-bottom: 20px;">
        <p style="color: #666; font-size: 16px;">Belum ada produk impian yang Anda simpan.</p>
        <a href="{{ route('kategori.index') }}" class="btn-merah-solid"
            style="margin-top: 20px; display: inline-block;">Cari Produk</a>
    </div>
    @else
    <div class="product-grid">
        @foreach($wishlists as $item)
        @if($item->produk)
        <div class="product-card">
            <a href="{{ route('produk.detail', $item->produk->id) }}" style="text-decoration: none; color: inherit;">
                <img src="{{ asset('images/products/' . $item->produk->gambar_produk) }}"
                    alt="{{ $item->produk->nama }}" class="product-img">
                <div class="product-info">
                    <h4 class="product-name text-red">{{ strtoupper($item->produk->nama) }}</h4>
                    <p class="product-price">IDR {{ number_format($item->produk->harga, 0, ',', '.') }}</p>
                </div>
            </a>

            <div class="wishlist-actions">
                <form action="{{ route('keranjang.tambah') }}" method="POST" style="flex: 1;">
                    @csrf
                    <input type="hidden" name="id_produk" value="{{ $item->produk->id }}">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" class="btn-merah-solid btn-sm" style="width: 100%;">+ Keranjang</button>
                </form>

                <button type="button" class="btn-outline-black btn-sm"
                    onclick="hapusWishlistItem(this, '{{ $item->produk->id }}')"
                    style="padding: 8px 12px; transition: all 0.2s;">
                    🗑️
                </button>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif
</main>
@endsection

@push('scripts')
<script>
window.hapusWishlistItem = function(button, productId) {
    // Cari elemen card terdekat dari tombol yang diklik
    const card = button.closest('.product-card');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Panggil endpoint toggle wishlist yang sudah ada
    fetch('/wishlist/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id_produk: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'removed') {
                // 1. Jalankan animasi CSS
                card.classList.add('fade-out');

                // 2. Tunggu animasi selesai (400ms sesuai CSS), lalu hapus dari HTML
                setTimeout(() => {
                    card.remove();

                    // 3. Update angka badge di Navbar secara dinamis
                    let badge = document.querySelector('.action-icon[title="Wishlist"] .cart-badge');
                    if (badge) {
                        let currentCount = parseInt(badge.innerText);
                        if (currentCount > 1) {
                            badge.innerText = currentCount - 1; // Kurangi angka
                        } else {
                            badge.remove(); // Hapus bulatan merah jika 0
                        }
                    }

                    // 4. Jika grid sudah kosong, reload halaman untuk menampilkan tampilan "Kosong" (Empty State)
                    const grid = document.querySelector('.product-grid');
                    if (grid && grid.children.length === 0) {
                        window.location.reload();
                    }
                }, 400);
            }
        })
        .catch(error => console.error('Error:', error));
};
</script>
@endpush