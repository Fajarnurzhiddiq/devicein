<header class="admin-navbar">
    <div class="search-container">
        <form action="{{ route('admin.search') }}" method="GET" class="search-container">
            <span class="search-icon">🔍</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pesanan, produk, atau pengguna..."
                class="search-input" required>
            <button type="submit" style="display: none;"></button>
        </form>
    </div>

    <div class="navbar-actions">
        <div class="notif-wrapper" id="notifWrapper">
            <button class="icon-btn" id="notifBtn" title="Notifikasi">
                🔔
                <!-- Sembunyikan badge merah jika tidak ada notif baru -->
                <span class="notif-badge" @style(['display: ' . ($notif_unread > 0 ? ' flex' : 'none'
                    )])>{{ $notif_unread }}</span>
            </button>

            <div class="notif-dropdown" id="notifDropdown">
                <div class="notif-header">
                    <h4>Notifikasi Baru</h4>
                    @if($notif_unread > 0)
                    <form action="{{ route('admin.notifikasi.readAll') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="mark-read"
                            style="background:none; border:none; cursor:pointer; padding:0;">Tandai dibaca</button>
                    </form>
                    @endif
                </div>

                <div class="notif-body">
                    @forelse($notif_dropdown as $notif)
                    @php
                    $bgClass = 'bg-blue'; $icon = '🛒';
                    if($notif->tipe == 'success') { $bgClass = 'bg-green'; $icon = '✅'; }
                    if($notif->tipe == 'warning') { $bgClass = 'bg-red'; $icon = '⚠️'; }
                    @endphp
                    <!-- Arahkan klik ke fungsi markAsRead agar is_read menjadi true -->
                    <a href="{{ route('admin.notifikasi.read', $notif->id) }}"
                        class="notif-item {{ $notif->is_read ? '' : 'unread' }}">
                        <div class="notif-icon {{ $bgClass }}">{{ $icon }}</div>
                        <div class="notif-content">
                            <strong>{{ $notif->judul }}</strong>
                            <p>{{ $notif->pesan }}</p>
                            <span class="notif-time">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </a>
                    @empty
                    <div style="padding: 20px; text-align: center; color: #888; font-size: 13px;">Belum ada notifikasi
                        baru.</div>
                    @endforelse
                </div>

                <div class="notif-footer">
                    <a href="{{ route('admin.notifikasi') }}">Lihat Semua Notifikasi ➔</a>
                </div>
            </div>
        </div>

        <div class="profile-wrapper" id="profileWrapper" style="position: relative; display: inline-block;">

            <div class="profile-dropdown-btn" id="profileBtn"
                style="cursor: pointer; display: flex; align-items: center; gap: 10px;">
                <img src="{{ asset('images/users/' . (auth()->user()->profil_picture ?? 'default.jpg')) }}" alt="Admin"
                    class="admin-avatar"
                    style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 1px solid #eee;">

                <div style="display: flex; flex-direction: column;">
                    <span class="admin-name"
                        style="font-size: 13px; font-weight: 700; color: #111;">{{ auth()->user()->name }}</span>
                    <span
                        style="font-size: 11px; color: #888;">{{ auth()->user()->role->role_name ?? 'Administrator' }}</span>
                </div>
                <span class="dropdown-arrow" style="font-size: 12px; color: #666;">▼</span>
            </div>

            <div class="profile-menu" id="profileMenu">
                <a href="{{ route('admin.profil.index') }}" class="menu-item">
                    <span class="icon">👤</span> Profil Saya
                </a>
                <div class="divider"></div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="menu-item text-red"
                        style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                        <span class="icon">🚪</span> Keluar Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notifBtn = document.getElementById('notifBtn');
        const notifDropdown = document.getElementById('notifDropdown');
        const notifWrapper = document.getElementById('notifWrapper');

        notifBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            notifDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            notifDropdown.classList.remove('show');
        });

        notifWrapper.addEventListener('click', function(event) {
            event.stopPropagation();
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');

        if (profileBtn && profileMenu) {
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                profileMenu.classList.toggle('show');
            });

            // Menutup menu jika klik di sembarang tempat
            document.addEventListener('click', function(e) {
                if (!profileMenu.contains(e.target)) {
                    profileMenu.classList.remove('show');
                }
            });
        }
    });
</script>

@endpush