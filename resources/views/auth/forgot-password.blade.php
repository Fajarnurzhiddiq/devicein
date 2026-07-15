@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<header class="auth-header">
    <div class="auth-nav-left">
        <a href="{{ route('login') }}" class="nav-link">LOGIN</a>
        <a href="{{ route('register') }}" class="nav-link">REGISTER</a>
    </div>

    <div class="auth-nav-center">
        <img src="{{ asset('images/dvcinlogo.png') }}" alt="Device.In Logo" class="logo">
    </div>

    <div class="auth-nav-right">
        <a href="{{ route('login') }}" class="back-button">
            <img src="{{ asset('images/back.png') }}" alt="Kembali">
        </a>
    </div>
</header>

<main class="login-main">
    <div class="login-container">

        <div class="login-form-section">

            <h2 class="auth-title">Lupa Kata Sandi?</h2>

            @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" id="forgotPasswordForm">
                @csrf

                <input type="email" name="email" class="input-field" placeholder="email/no telpon"
                    value="{{ old('email') }}" required>

                <input type="password" name="password" class="input-field" placeholder="kata sandi baru" required>

                <button type="submit" class="btn-submit">Atur ulang sandi</button>
            </form>
        </div>

        <div class="divider"></div>

        <div class="social-login-section">
            <button class="btn-social">
                <img src="{{ asset('images/google.png') }}" alt="Google Icon" class="social-icon">
                <span>Google</span>
            </button>

            <button class="btn-social">
                <img src="{{ asset('images/Facebook.png') }}" alt="Facebook Icon" class="social-icon">
                <span>Facebook</span>
            </button>

            <button class="btn-social">
                <img src="{{ asset('images/tiktok.png') }}" alt="Tiktok Icon" class="social-icon">
                <span>Tiktok</span>
            </button>

            <button class="btn-social">
                <img src="{{ asset('images/x.png') }}" alt="X Icon" class="social-icon">
                <span>x</span>
            </button>
        </div>

    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/forgot-password.js') }}"></script>
@endpush