@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
<link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')

<section class="hero-section">
    <div class="hero-text">
        <h1>Selamat datang di Device.<span class="text-red">In</span></h1>
        <p>Device.In Toko Laptop dan Komputer Terpercaya di Indonesia menjual berbagai macam kategori produk laptop,
            gadget, dan komputer. Mulai dari Ultrabook, PC desktop, PC tablet, Printer, Projector, Scanner, Software,
            hingga berbagai macam peripheral dan aksesoris baik untuk laptop maupun PC desktop.</p>
    </div>
    <div class="hero-image">
        <img src="{{ asset('images/bghome.jpg') }}" alt="Device In Big Logo">
    </div>
</section>

<section class="about-section">
    <h2 class="section-title">Tentang <span class="text-red">Kami</span></h2>
    <div class="about-content">
        <div class="about-logo">
            <img src="{{ asset('images/dvcinlogo.png') }}" alt="Device.In">
        </div>
        <div class="about-text">
            <h3>Kenapa memilih kami?</h3>
            <p>DEVICE.IN berkomitmen memberikan pengalaman berbelanja online yang aman, nyaman, mudah, menyenangkan,
                dimana saja dan kapan saja. Koleksi lengkap untuk semua kebutuhan Anda Menghadirkan berbagai produk IT
                terlengkap dari berbagai merek. Pilihan dapat dilihat dari kategori yang tersusun sistematis mulai dari
                kategori Computer & Notebooks, Aksesoris Komputer, Office Supplies, dan Office Equipment.</p>
        </div>
    </div>
</section>

<section class="hotsale-section">
    <h2 class="section-title">PRODUK <span class="text-red">TERLARIS</span></h2>
    <p class="section-subtitle">Cepat dan dapatkan produk diskon panas kami sebelum terlambat! Dengan penawaran luar
        biasa dan harga mencengangkan, Anda tidak akan menemukan waktu yang lebih baik untuk meningkatkan hidup Anda
        dengan produk berkualitas premium kami!</p>

    <div class="products-grid">
        @forelse($produkTerbaru as $produk)
        <div class="product-card">

            <a href="{{ route('produk.detail', $produk->id) }}" class="product-main-link">
                <div class="product-image-box">
                    <img src="{{ asset('images/products/' . $produk->gambar_produk) }}" alt="{{ $produk->nama }}">
                </div>

                <div class="product-info">
                    <h4>{{ $produk->nama }}</h4>
                    <p class="price-discount">IDR {{ number_format($produk->harga - 0, 0, ',', '.') }}

                    </p>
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
            <a href="#" class="product-main-link">
                <div class="product-image-box">
                    <img src="{{ asset('images/dummy-msi.png') }}" alt="MSI GF THIN 12UC">
                </div>
                <div class="product-info">
                    <h4>MSI GF THIN 12UC</h4>
                    <p class="price-discount">IDR 13.499.000 <span class="price-strike">IDR 15.000.000</span></p>
                </div>
            </a>
        </div>
        @endforelse
    </div>
</section>

<section class="contact-section">
    <h2 class="section-title">KONTAK <span class="text-red">KAMI</span></h2>
    <p class="section-subtitle">Kami siap menerima keritik dan saran dari para pelanggan.</p>

    <div class="contact-container">
        <div class="contact-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d109.383182!3d-6.885834!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fca78e8736e6b%3A0xc3c683b9c8bc8476!2sPemalang%2C%20Kabupaten%20Pemalang%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <div class="contact-form-box">
            @if(session('success_kontak'))
            <div class="alert-success" style="color: green; margin-bottom:15px; font-weight:bold;">
                {{ session('success_kontak') }}
            </div>
            @endif
            <form action="{{ route('kontak.kirim') }}" method="POST">
                @csrf
                <div class="input-group">
                    <img src="{{ asset('images/default.png') }}" alt="User">
                    <input type="text" name="nama" placeholder="Nama" required>
                </div>
                <div class="input-group">
                    <img src="{{ asset('images/mail.png') }}" alt="Email">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="input-group align-top">
                    <img src="{{ asset('images/pesan.png') }}" alt="Pesan">
                    <textarea name="pesan" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>

                <button type="submit" class="btn-kirim">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/beranda.js') }}"></script>
@endpush