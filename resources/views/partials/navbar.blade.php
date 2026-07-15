<nav class="main-navbar">
    <div class="nav-brand">
        <a href="{{ route('beranda') }}">
            <img src="{{ asset('images/dvcinlogo.png') }}" alt="Device.In Logo" class="logo-img">
        </a>
    </div>

    <div class="nav-links">
        <a href="{{ route('beranda') }}" class="{{ Request::is('/') ? 'active' : '' }}">HOME</a>
        <a href="{{ route('kategori.index') }}" class="{{ Request::is('kategori*') ? 'active' : '' }}">KATEGORI</a>

        <form action="{{ route('produk.cari') }}" method="GET" class="search-box">
            <input type="text" name="keyword" placeholder="cari produk" value="{{ request('keyword') }}" required>
            <button type="submit">
                <img src="{{ asset('images/search.png') }}" alt="Search">
            </button>
        </form>
    </div>

    <div class="nav-actions">
        @guest
        <a href="{{ route('login') }}" class="btn-outline-red">Login</a>
        <a href="{{ route('register') }}" class="btn-solid-red">Register</a>
        @else
        <div class="user-menu">

            <a href="{{ route('wishlist.index') }}" class="action-icon" title="Wishlist" style="position: relative;">
                <img src="{{ asset('images/love.png') }}" alt="Wishlist">

                @php
                // Menghitung jumlah produk di wishlist user
                $wishlistCount = \App\Models\Wishlist::where('id_pengguna', Auth::id())->count();
                @endphp

                @if($wishlistCount > 0)
                <span class="cart-badge">{{ $wishlistCount }}</span>
                @endif
            </a>

            <a href="{{ route('keranjang.index') }}" class="action-icon" title="Keranjang" style="position: relative;">
                <img src="{{ asset('images/cart.png') }}" alt="Cart">

                @php
                // Menghitung jumlah macam produk di keranjang user
                $cartCount = \App\Models\Keranjang::where('id_pengguna', Auth::id())->count();
                @endphp

                @if($cartCount > 0)
                <span class="cart-badge">{{ $cartCount }}</span>
                @endif
            </a>

            <a href="{{ route('profil.index') }}" class="action-icon" title="Profil">
                <img src="{{ asset('images/' . (Auth::user()->profil_picture ?? 'default.png')) }}" alt="Profil"
                    style="border-radius: 50%; object-fit: cover;">
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline" id="logoutForm">
                @csrf
                <button type="submit" class="btn-logout-icon" title="Logout">
                    <img src="{{ asset('images/logout.png') }}" alt="Logout">
                </button>
            </form>
        </div>
        @endguest
    </div>
</nav>

<div id="customLogoutModal" class="modal-overlay hidden">
    <div class="modal-box">
        <h3>Konfirmasi Logout</h3>
        <p>Apakah Anda yakin ingin keluar dari Device.In?</p>
        <div class="modal-actions">
            <button type="button" class="btn-batal" id="btnBatalLogout">Batal</button>
            <button type="button" class="btn-ya" id="btnYaLogout">Ya, Logout</button>
        </div>
    </div>
</div>