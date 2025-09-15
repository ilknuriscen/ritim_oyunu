@php use App\Models\User; @endphp
@extends('layout')
@section('head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link rel="stylesheet" href='/css/songlist.css'>
    <link rel="stylesheet" href='/css/leaderBoard.css'>
@endsection

@section('main')
    <div class="leaderboard container">
        <img src="" class="theme-img">
        <div class="song-info-container">
            <img src="{{ $song->albumArt }}" alt="Album Art" class="album-art">
            <div class="song-info">
                <div class="song-title">{{ $song->name }}</div>
                <div class="song-artist">{{ $song->artistName }}</div>
            </div>
        </div>
        <table>
            <thead>
            <tr>
                <td></td>
                <td>
                    Oyuncu
                </td>
                <td>
                    Skor
                </td>
            </tr>
            </thead>
            <tbody>
            @for($i = 0; $i < count($entries); $i++)
                @php
                    $u = User::find($entries[$i]->user_id)
                @endphp
                <tr id="entry-{{$entries[$i]->id}}">
                    @switch($i)
                        @case(0)
                            <td id="winner">
                            @break
                        @case(1)
                            <td id="runner-up">
                            @break
                        @case(2)
                            <td id="second-runner-up">
                            @break
                        @default
                            <td id="">
                            @break
                        @endswitch
                                {{$i+1}}</td>
                            <td><img src="/images/icon/{{$u->icon}}">
                                <p>{{$u->name}}</p></td>
                            <td>{{$entries[$i]->score}}</td>
                </tr>
            @endfor

            </tbody>
        </table>
        <br>
        <a href="/">Ana sayfaya dön</a>
    </div>
    </div>
    <script>
        function search() {
            var text = document.getElementById('search').value;
            const tr = document.getElementsByTagName('tr');
            for (let i = 1; i < tr.length; i++) {
                if (!tr[i].children[1].children[1].innerHTML.toLowerCase().includes(
                    text.toLowerCase()
                )) {
                    tr[i].style.display = 'none';
                } else {
                    tr[i].style.display = '';
                }
            }
        }
    </script>
@endsection



