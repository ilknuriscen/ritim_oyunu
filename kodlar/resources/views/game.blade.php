<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="/css/game.css"/>
</head>
<body>
<canvas id="noteCanvas"></canvas>

<div class="canvas_container_container">
    <div class="canvas_container">
        <canvas class="notes_canvas" id="canvas" width="600" height="800"></canvas>
        <div class="buttons_container">
            <div class="button">D</div>
            <div class="button">F</div>
            <div class="button">J</div>
            <div class="button">K</div>
            <div class="button" id="5k" style="display: none">L</div>
        </div>
    </div>
</div>

<div class="combo_container">
    <div class="circular-progress">
        <div class="circular-progress-inner">
            1x
        </div>
    </div>
</div>

<div class="info_panel">
    <div class="song_info_container">
        <img src="{{ $song->albumArt }}" alt="Album Art" class="album_art">
        <div class="song_info">
            <div class="song_title">{{ $song->name }}</div>
            <div class="song_artist">{{ $song->artistName }}</div>
        </div>
    </div>
    <div class="player_container">
        <div id="ytplayer"></div>
        <div class="progress_bar">
            <div id="progress"></div>
        </div>
    </div>
    <div class="score_container">
        <div class="score_text">
            <span class="score_label">SKOR</span>
            <span id="score">0</span>
        </div>
    </div>
</div>

<div class="start_screen">
    <p>Yükleniyor...</p>
</div>

<script src="/js/game/utils.js"></script>
<script src="/js/game/beatmap.js"></script>
<script src="/js/game/ytHelper.js"></script>
<script src="/js/game/game.js"></script>
<script>
    const songId = "{{$songId}}";
    const lbToken = "{{$lbHash}}";
    const ytvid = "{{$ytVideoId}}";
    const csrf = "{{@csrf_token()}}"
</script>
<script>
    const game = new Game(document.getElementById('canvas'), new Beatmap("{!! str_replace("\"", "\\\"", $trackData) !!}"), "youtube");
    window.addEventListener("keydown", e => game.keyDownEventHandler(e));
    window.addEventListener("keyup", e => game.keyUpEventHandler(e));
</script>

<script>
    const canvas = document.getElementById("noteCanvas");
    const ctx = canvas.getContext("2d");

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const notes = [];
    const noteCount = 50;

    class BackgroundNote {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 20 + 10;
            this.speedY = Math.random() * 2 + 1;
            this.opacity = Math.random() * 0.5 + 0.5;
        }

        update() {
            this.y -= this.speedY;
            if (this.y < -this.size) {
                this.y = canvas.height + this.size;
                this.x = Math.random() * canvas.width;
            }
        }

        draw() {
            ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
            ctx.font = `${this.size}px Arial`;
            ctx.fillText("♪", this.x, this.y);
        }
    }

    function init() {
        for (let i = 0; i < noteCount; i++) {
            notes.push(new BackgroundNote());
        }
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        notes.forEach((note) => {
            note.update();
            note.draw();
        });
        requestAnimationFrame(animate);
    }

    init();
    animate();
</script>
</body>
</html>
