<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Device.In</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/admin/style.css') }}">
    @stack('styles')
</head>

<body>
    <div class="admin-wrapper">
        @include('admin.partials.sidebar')

        <div class="main-panel">
            @include('admin.partials.navbar')

            <main class="content-area">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/admin/main.js') }}"></script>
    @stack('scripts')
</body>

</html>