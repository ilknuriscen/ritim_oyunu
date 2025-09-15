@php
    $icons = ['1.png', '2.png', '3.png', '4.png',
              '5.png', '6.png', '7.png', '8.png',
              '9.png', '10.png', '11.png', '12.png'];
@endphp
@extends('layout')
@section('head')
    <title>Oyuna Kayıt Ol</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
@section('main')
    <div class="container">
        <div class="form-section">
            <h1>📝 Kayıt Ol</h1>
            <form id="registerForm" action="{{ route('register') }}" method="POST" onsubmit="return validateForm()">
                @csrf
                <div class="input-group">
                    <label for="username">Kullanıcı Adı <span style="color: red;">*</span></label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="input-group">
                    <label for="email">E-posta <span style="color: red;">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="input-group">
                    <label for="password">Şifre <span style="color: red;">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Şifre Tekrar <span style="color: red;">*</span></label>
                    <input type="password" id="password_confirmation" name="passwordConfirm" required>
                </div>

                @foreach($icons as $image)
                        <input type="radio" name="icon" id="icon-{{ $image }}" value="{{ $image }}" required>
                @endforeach

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Kayıt Ol ✨</button>
                    <button onclick="window.location='{{ route('login') }}'" class="btn btn-secondary">Giriş Yap 🌟</button>
                </div>
            </form>
        </div>

        <div class="icon-section">
            <h2>🎨 İkon Seç 🌟</h2>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="icons">
                    @foreach($icons as $image)
                        <label class="icon-label" for="icon-{{ $image }}">
                            <img src="{{ asset('images/icon/' . $image) }}" alt="İkon">
                        </label>
                    @endforeach
                </div>
            </form>
        </div>
    </div>

    <script>
        function validateForm() {
            const selectedIcon = document.querySelector('input[name="icon"]:checked');
            if (!selectedIcon) {
                alert("Lütfen bir ikon seçiniz.");
                return false;
            }
            return true;
        }

        document.querySelectorAll('.icon-label').forEach(label => {
            label.addEventListener('click', function() {
                document.querySelectorAll('.icon-label').forEach(lbl => lbl.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
    </script>
@endsection
