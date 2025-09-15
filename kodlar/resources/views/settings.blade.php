@extends('layout')
@section('head')
    <title>Ayarlar</title>
    <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
@endsection
@section('main')
<div class="container">
    <div class="form-section">
<h1>Oyun Hızı</h1>
        <div class="speed-settings">
            <label for="game-speed">Hız Seviyesi</label>
            <input type="range" id="game-speed" name="game_speed" min="50" max="300" value="100" step="5" oninput="updateSpeedLabel(this.value)">
            <span id="speed-label">100%</span>
        </div>
        <div class="btn-container">
            <button type="submit" class="btn btn-primary" onclick="saveSettings()">Güncelle ✅</button>
            <button onclick="window.location='{{ route('song') }}'" type="button" class="btn btn-secondary">Geri Dön 🌟</button>
        </div>
    </div>
</div>
<script>
    function saveSettings() {
        localStorage.setItem("game.speed", (parseInt(document.getElementById("game-speed").value) / 100) * .4)
    }

    function updateSpeedLabel(value) {
        document.getElementById('speed-label').innerText = value + '%';
    }

    document.getElementById("game-speed").value = (parseInt(localStorage.getItem("game.speed") || .4) * 100) / .4;
    updateSpeedLabel(document.getElementById("game-speed").value)
</script>
@endsection
