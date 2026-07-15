@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<header class="auth-header">
    <div class="auth-nav-left">
        <a href="{{ route('login') }}" class="nav-link active">LOGIN</a>
        <a href="{{ route('register') }}" class="nav-link">REGISTER</a>
    </div>

    <div class="auth-nav-center">
        <img src="{{ asset('images/dvcinlogo.png') }}" alt="Device.In Logo" class="logo">
    </div>

    <div class="auth-nav-right">
        <a href="/" class="back-button">
            <img src="{{ asset('images/back.png') }}" alt="Kembali">
        </a>
    </div>
</header>

<main class="login-main">
    <div class="login-container">

        <div class="login-form-section">
            @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
            @endif

            @if (session('success'))
            <div class="alert-success" style="color: green; font-weight: bold; margin-bottom: 10px;">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf <input type="email" name="email" class="input-field" placeholder="email"
                    value="{{ old('email') }}" required>
                <input type="password" name="password" class="input-field" placeholder="password" required>

                <button type="submit" class="btn-submit">LOGIN</button>
            </form>

            <div class="forgot-password">
                Lupa kata sandi? <a href="{{ route('password.request') }}">Atur ulang</a>
            </div>
        </div>

        <div class="divider"></div>

        <div class="social-login-section">
            <a href="{{ route('google.login') }}" class="btn-social" style="text-decoration: none;">
                <img src="{{ asset('images/google.png') }}" alt="Google Icon" class="social-icon">
                <span>Google</span>
            </a>

            <button type="button" class="btn-social"
                onclick="alert('Fitur login dengan Facebook sedang dalam tahap pengembangan.')">
                <img src="{{ asset('images/Facebook.png') }}" alt="Facebook Icon" class="social-icon">
                <span>Facebook</span>
            </button>

            <button type="button" class="btn-social"
                onclick="alert('Fitur login dengan Tiktok sedang dalam tahap pengembangan.')">
                <img src="{{ asset('images/tiktok.png') }}" alt="Tiktok Icon" class="social-icon">
                <span>Tiktok</span>
            </button>

            <button type="button" class="btn-social"
                onclick="alert('Fitur login dengan X sedang dalam tahap pengembangan.')">
                <img src="{{ asset('images/x.png') }}" alt="X Icon" class="social-icon">
                <span>x</span>
            </button>
        </div>

    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/login.js') }}"></script>
@endpush