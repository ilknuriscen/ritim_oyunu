@php
    $icons = ['1.png', '2.png', '3.png', '4.png',
              '5.png', '6.png', '7.png', '8.png',
              '9.png', '10.png', '11.png', '12.png'];
@endphp

@extends('layout')

@section('head')
    <title>Profil Düzenle</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('main')
    <div class="container">
        <div class="form-section">
            <h1>👤 Profil Bilgilerini Güncelle</h1>
            @if(session('success'))
                <div class="success-message">{{ session('success') }}</div>
            @endif
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="name">Ad <span style="color: red;">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="input-group">
                    <label for="email">E-posta <span style="color: red;">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="input-group">
                    <label for="password">Yeni Şifre</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Şifre Tekrar</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                </div>
                @foreach($icons as $image)
                <input type="radio" name="icon" id="icon-{{ $image }}" value="{{ $image }}" {{ $user->icon === $image ? 'checked' : '' }}>
                @endforeach

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Güncelle ✅</button>
                    <button onclick="window.location='{{ route('song') }}'" type="button" class="btn btn-secondary">Geri Dön 🌟</button>
                </div>
            </form>
        </div>

        <div class="icon-section">
            <h2>🎨 Yeni İkon Seç</h2>
            <div class="icons">
                @foreach($icons as $image)
                    <label class="icon-label {{ $user->icon === $image ? 'selected' : '' }}" for="icon-{{ $image }}">
                        <img src="{{ asset('images/icon/' . $image) }}" alt="İkon">
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.icon-label').forEach(label => {
            label.addEventListener('click', function () {
                document.querySelectorAll('.icon-label').forEach(lbl => lbl.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
    </script>
@endsection
