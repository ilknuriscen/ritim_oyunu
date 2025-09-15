@extends('layout')

@section('head')
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('main')
    <div id="dashboard-page">
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="{{ route('admin.users.index') }}">Kullanıcılar</a> |
            <a href="{{ route('admin.songs.index') }}">Şarkılar</a>
        </nav>
        {{-- İstatistik kartlarını buraya ekleyebilirsin --}}
    </div>
@endsection
