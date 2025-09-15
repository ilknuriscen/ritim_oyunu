<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaderBoardController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\SongController;
use App\Http\Middleware\isAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\IconController;
use App\Http\Controllers\HomeController;

// 🔒 Ana Sayfa Yönlendirme
Route::get('/', function () {
    if (Auth::check()) {
        return redirect("/songs");
    }
    return redirect('/home');
})->name('home');

// 🧑‍💻 Giriş / Kayıt / Çıkış
Route::get('/home', [HomeController::class, 'index'])->name('login');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// 🎵 Şarkı Listesi
Route::get('/songs', [SongController::class, 'index'])->name('song');
Route::get("/songs/upload", [SongController::class, 'upload']);
Route::post("/songs/upload_osu", [SongController::class, 'uploadOsu']);
Route::get("/covers/{id}", [SongController::class, 'getCover']);

// 🎮 Oyun ve Lider Tablosu
Route::get("/play/{id}", [GameController::class, 'game']);
Route::put("/api/leaderboard", [GameController::class, 'postLeaderboardEntry']);
Route::get("/leaderboard/{id}", [LeaderBoardController::class, 'index']);
Route::get("/api/leaderboard/{id}", [LeaderBoardController::class, 'api']);
Route::get("/api/songinfo/{id}", [SongController::class, 'api']);

// 👤 Profil (sadece giriş yapmış kullanıcılar erişebilir)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});
Route::get("/settings", [HomeController::class, 'settings'])->name('settings');

// Oyuncular (users tablosu)
// Admin alanı (auth ve is_admin middleware’lerini kendine göre eklemeyi unutma)
Route::middleware(isAdmin::class)->prefix('admin')->name('admin.')->group(function() {

    // ─── Kullanıcı Yönetimi ──────────────────────────────────────────
    Route::get('users', [AdminController::class, 'users'])->name('users.index');
    Route::post('users', [AdminController::class, 'addUser'])->name('users.store');
    Route::post('users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');

    // ─── Şarkı Yönetimi ──────────────────────────────────────────────
    Route::get('songs', [AdminController::class, 'songs'])->name('songs.index');
    Route::post('songs', [AdminController::class, 'addSong'])->name('songs.store');
    Route::post('songs/{song}', [AdminController::class, 'updateSong'])->name('songs.update');

    // ─── Dashboard’a istersen buraya ekle ────────────────────────────
    Route::view('/', 'admin.index')->name('dashboard');
});
