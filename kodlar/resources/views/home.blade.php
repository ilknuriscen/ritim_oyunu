@extends('layout')
@section('head')
    <title>Hemen Oyna</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection
@section('main')

    <div class="title-container">
        <h1>RitimSever</h1>
    </div>

    <canvas id="noteCanvas"></canvas>

    <div class="button-container">
        <button class="play-button" onclick="window.location.href='{{ route('login') }}'">Hemen Oyna</button>
    </div>

    <script>
        const canvas = document.getElementById("noteCanvas");
        const ctx = canvas.getContext("2d");

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const notes = [];
        const noteCount = 50;

        class Note {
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
                notes.push(new Note());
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
@endsection
