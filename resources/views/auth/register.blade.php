@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<header class="auth-header">
    <div class="auth-nav-left">
        <a href="{{ route('login') }}" class="nav-link">LOGIN</a>
        <a href="{{ route('register') }}" class="nav-link active">REGISTER</a>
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
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" id="registerForm">
                @csrf

                <input type="text" name="name" class="input-field" placeholder="Nama" value="{{ old('name') }}"
                    required>
                <input type="email" name="email" class="input-field" placeholder="email" value="{{ old('email') }}"
                    required>
                <input type="password" name="password" class="input-field" placeholder="password" required>
                <input type="password" name="password_confirmation" class="input-field"
                    placeholder="konfirmasi password" required>

                <button type="submit" class="btn-submit">REGISTER</button>
            </form>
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
<script src="{{ asset('js/register.js') }}"></script>
@endpush