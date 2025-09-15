@php use App\Models\User;use Illuminate\Support\Facades\Auth; @endphp
    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('head')
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-image: url('{{ asset('images/background.png') }}');
        background-size: cover;
        background-position: center;
        margin: 0;
        padding: 0;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .user-menu {
    }

    .user-menu img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid white;
        box-shadow: 0 0 5px #000;
    }

    .dropdown {
        display: none;
        position: absolute;
        top: 60px;
        right: 0;
        background-color: white;
        border: 1px solid #ccc;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        padding: 10px;
        min-width: 150px;
    }

    .dropdown a {
        display: block;
        color: black;
        text-decoration: none;
        padding: 8px;
        border-radius: 5px;
    }

    .dropdown a:hover {
        background-color: #f0f0f0;
    }

    .top-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        padding: 20px 30px;
        z-index: 1000;

        display: flex;
        justify-content: end;
        gap: 16px;
    }

    .level-container {
        display: flex;
        align-items: start;
        justify-content: center;
        flex-direction: column;
        color: white;
    }

    .fg {
        flex-grow: 1;
    }

    .topbar-btn {
        background-color: #fffc;
        border-radius: 16px;
        padding: 16px;
        line-height: 26px;
        text-decoration: none;
        color: black;
        font-weight: bold;
        transition: all 0.1s ease;
    }

    .topbar-btn:hover {
        background-color: #fffe;
    }

    .topbar-btn.active {
        background-color: #fff;
    }
</style>
<body>

@if(Auth::check())
    <div class="top-bar">
            @php
                $user = User::find(Auth::id());
                $xp = $user->xp;
                $level = floor($xp / 80000);
            @endphp
        <a class="topbar-btn {{Request::path() == "songs" ? "active" : ""}}" href="/songs">
            Oyna
        </a>
        <a class="topbar-btn {{Request::path() == "songs/upload" ? "active" : ""}}" href="/songs/upload">
            Şarkı Yükle
        </a>
        @if ($user->role == "admin")
            <a class="topbar-btn {{str_starts_with(Request::path(), "admin") ? "active" : ""}}" href="/admin">
                Admin Paneli
            </a>
        @endif
        <div class="fg"></div>
        <div class="level-container">
            Seviye: {{$level}} ({{number_format($xp)}} XP)
            <progress value="{{$xp % 80000}}" max="{{80000}}"></progress>
        </div>
        <div class="user-menu">
            <img src="{{ asset('images/icon/' . Auth::user()->icon) }}" onclick="toggleDropdown()" alt="User Icon">
            <div class="dropdown" id="userDropdown">
                <a href="{{ route('profile.edit') }}">📝 Profil Düzenle</a>
                <a href="{{ route('settings') }}">⚙️ Ayarlar</a>
                <a href="{{ route('logout') }}">🚪 Çıkış Yap</a>
            </div>
        </div>
    </div>
@endif

@yield('main')

<script>
    function toggleDropdown() {
        let dropdown = document.getElementById('userDropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    document.addEventListener('click', function (event) {
        let dropdown = document.getElementById('userDropdown');
        let icon = document.querySelector('.user-menu img');
        if (!icon.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });
</script>
</body>
</html>
