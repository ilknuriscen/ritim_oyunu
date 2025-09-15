@extends('layout')

@section('head')
    <title>Şarkı Yönetimi</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('main')
    <div id="songs-page">
        <h1>Şarkılar Paneli</h1>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Artist</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
            </thead>
            <tbody>
            @foreach($songs as $song)
                <form method="POST" action="{{ route('admin.songs.update', $song) }}">
                    @csrf
                    <tr>
                        <td>{{ $song->id }}</td>
                        <td>
                            <input type="text" name="name" value="{{ $song->name }}">
                        </td>
                        <td>
                            <input type="text" name="artistName" value="{{ $song->artistName }}">
                        </td>
                        <td>
                            <select name="state">
                                <option {{$song->state == "PENDING" ? "selected" : ""}} value="PENDING">Onay Bekliyor</option>
                                <option {{$song->state == "APPROVED" ? "selected" : ""}} value="APPROVED">Onaylandı</option>
                                <option {{$song->state == "BANNED" ? "selected" : ""}} value="BANNED">Engellendi/Arşiv</option>
                            </select>
                        </td>
                        <td>
                            <button type="submit">Güncelle</button>
                        </td>
                    </tr>
                </form>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
