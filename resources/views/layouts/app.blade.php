<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Device In - E-Commerce Elektronik</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    @stack('styles')
</head>

<body>

    @if(!Request::is('login') && !Request::is('register') && !Request::is('lupa-sandi'))
    @include('partials.navbar')
    @endif

    <main>
        @yield('content')
    </main>

    @if(!Request::is('login') &&
    !Request::is('register') &&
    !Request::is('lupa-sandi') &&
    !Request::is('keranjang') &&
    !Request::is('checkout') &&
    !Request::is('riwayat-transaksi') &&
    !Request::is('riwayat-transaksi/*'))

    @include('partials.footer')
    @endif


    <script src="{{ asset('js/global.js') }}"></script>
    @stack('scripts')

    @if(session('success'))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showCustomAlert("{{ session('success') }}");
    });
    </script>
    @endif

    @if(session('error'))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showCustomAlert("{{ session('error') }}");
    });
    </script>
    @endif

    <div id="custom-alert-container"></div>

</body>

</html>