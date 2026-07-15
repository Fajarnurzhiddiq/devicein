<aside class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo-box">D</div>
        <div class="logo-text">
            <h2>Device.In</h2>
            <span>Admin Panel</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <span class="menu-icon">📊</span> Dashboard
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <a href="{{ route('admin.produk.index') }}">
                <span class="menu-icon">📦</span> Produk
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <a href="{{ route('admin.pesanan.index') }}">
                <span class="menu-icon">🛒</span> Pesanan
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <a href="{{ route('admin.pengguna.index') }}">
                <span class="menu-icon">👥</span> Pengguna
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <a href="{{ route('admin.laporan.index') }}">
                <span class="menu-icon">📊</span> Laporan
            </a>
        </li>
    </ul>

    <ul class="sidebar-menu bottom-menu">
        <li class="menu-item">
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-sidebar-logout">
                    <span class="menu-icon">🚪</span> Logout
                </button>
            </form>
        </li>
    </ul>
</aside>