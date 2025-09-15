@extends('layout')
@section('head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şarkı Yükle</title>
    <link rel="stylesheet" href='/css/leaderBoard.css'>
    <link rel="stylesheet" href='/css/uploadSong.css'>
@endsection

@section('main')
    <div class="container">
        <form method="POST" enctype="multipart/form-data" action="/songs/upload_osu">
            @csrf
            <label>
                <span class="form-title">Şarkı Adı</span>
                <input type="text" name="title" value="{{old("title")}}">
                @if ($errors->has("title"))
                    @foreach($errors->get("title") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <label>
                <span class="form-title">Artist Adı</span>
                <input type="text" name="artist" value="{{old("artist")}}">
                @if ($errors->has("artist"))
                    @foreach($errors->get("artist") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <label>
                <span class="form-title">Gerekli Seviye</span>
                <input type="number" name="requiredLevel" value="{{old("requiredLevel")}}">
                @if ($errors->has("requiredLevel"))
                    @foreach($errors->get("requiredLevel") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <label>
                <span class="form-title">Albüm Resmi</span>
                <input type="file" name="cover">
                @if ($errors->has("cover"))
                    @foreach($errors->get("cover") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <label>
                <span class="form-title">.osu Dosyası</span>
                <input type="file" name="osuFile">
                @if ($errors->has("osuFile"))
                    @foreach($errors->get("osuFile") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <label>
                <span class="form-title">YouTube video linki</span>
                <input type="url" name="youtubeUrl" value="{{old("youtubeUrl")}}">
                @if ($errors->has("youtubeUrl"))
                    @foreach($errors->get("youtubeUrl") as $err)
                        <span class="form-error">{{$err}}</span>
                    @endforeach
                @endif
            </label>
            <input type="submit" value="Yükle">
        </form>
    </div>
@endsection
