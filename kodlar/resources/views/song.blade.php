@extends('layout')
@section('head')
    <title>Şarkı Listesi</title>
    <link rel="stylesheet" href="{{ asset('css/songlist.css') }}">
@endsection
@section("main")

    <div class="mainpage">
        <div class="song-list">
            @foreach($songs as $index => $song)

                <div class="song-info-container" onclick="loadSongInfo({{$song->id}})">
                    <img src="{{ $song->albumArt }}" alt="Album Art" class="album-art" loading="lazy">
                    <div class="song-info">
                        <div class="song-title">{{ $song->name }}</div>
                        <div class="song-artist">{{ $song->artistName }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="song-info">
            <div class="song-leaderboard">
                <h1>Yüksek Skorlar</h1>
                <div id="lbList">

                </div>
            </div>
            <div id="pleaseSelect">
                <h3 style="text-align: center">Bir şarkı seçin.</h3>
            </div>
            <div class="song-info-container">
                <img
                    src="" loading="lazy"
                    alt="Album Art" class="album-art" id="songArt">
                <div class="song-info">
                    <div class="song-title" id="songTitle">Bad Apple!! (feat. nomico) (Nasca Remix)</div>
                    <div class="song-artist" id="songArtist">EastNewSound, nomico, Nasca, KISAKI</div>
                    <div class="song-artist">Gerekli Seviye: <span id="levelReq">5</span></div>
                </div>
            </div>
            <div class="song-play">
                <button class="song-play-button" id="playButton" disabled>
                    <span>Oyna</span>
                    <span class="show-on-disabled">(Minimum seviye: <span id="btnLevelReq">0</span>)</span>
                </button>
            </div>
        </div>
    </div>
    <script src="/js/index.js"></script>
@endsection
