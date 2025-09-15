@extends('layout')

@section('head')
    <title>Kullanıcı Yönetimi</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('main')
    <main id="users-page">
        <h1>Oyuncular Paneli</h1>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Email</th>
                <th>Şifre (İsteğe Bağlı)</th>
                <th>İşlemler</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <input type="text" name="name" value="{{ $user->name }}" placeholder="Ad" required></td>
                        <td>
                            <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" required>
                        </td>
                        <td>
                            <input type="password" name="password" placeholder="Yeni Şifre (isteğe bağlı)"></td>
                        <td>
                            <button class="update">Güncelle</button>
                            <button class="delete" type="submit" name="delete" value="1"
                                    onclick="return confirm('Silmek istediğine emin misin?')">Sil
                            </button>
                </form>
                </td>
                </tr>
                </form>
            @endforeach
            </tbody>
        </table>
    </main>
@endsection
