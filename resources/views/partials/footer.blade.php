<footer class="main-footer">
    <div class="footer-left">
        <img src="{{ asset('images/dvcinlogo.png') }}" alt="Device.In" class="footer-logo">
    </div>

    <div class="footer-center-left">
        <p>Jl. Jendral sudirman no 45 Pemalang, Jawa Tengah</p>
        <p>copyright © 2026 Device.in All rights reserved</p>
    </div>

    <div class="footer-center-right">
        <h4>Kategori</h4>
        <ul>
            <li><a href="{{ route('kategori.detail', 'Laptop') }}">Laptop</a></li>
            <li><a href="{{ route('kategori.detail', 'Handphone') }}">Handphone</a></li>
            <li><a href="{{ route('kategori.detail', 'PC') }}">PC</a></li>
            <li><a href="{{ route('kategori.detail', 'Konsol') }}">Konsol</a></li>
        </ul>
    </div>

    <div class="footer-right">
        <div class="social-icons">
            <img src="{{ asset('images/instagram.svg') }}" alt="Instagram">
            <img src="{{ asset('images/whatsapp.svg') }}" alt="WhatsApp">
            <img src="{{ asset('images/tiktok.png') }}" alt="TikTok">
            <img src="{{ asset('images/youtube.svg') }}" alt="YouTube">
        </div>
    </div>
</footer>