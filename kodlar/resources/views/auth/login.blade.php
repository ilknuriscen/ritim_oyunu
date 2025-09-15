@extends('layout')
@section('head')
    <title>Oyuna Giriş</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection
@section('main')
    <div class="container">
        <div class="form-section">
            <h1>🎮 Oyuna Giriş 🕹️</h1>
            @if(strlen($message) > 0)
                <div class="login-alert">{{$message}}</div>
            @endif
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="username">E-Posta <span style="color: red;">*</span></label>
                    <input type="email" id="username" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Şifre <span style="color: red;">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="btn-container">
                    <button type="submit" class="btn btn-secondary">Giriş Yap 🌟</button>
                    <button onclick="window.location='{{ route('register') }}'" class="btn btn-primary">Kayıt Ol ✨</button>
                </div>
            </form>
        </div>
    </div>
@endsection

