<?php

namespace App\Http\Controllers;

use App\Models\LeaderboardEntry;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function game(Request $request, int $songId)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $song = Song::find($songId);
        if ($song == null) return redirect("/songs");
        $user = User::find(Auth::id());
        if ($user == null) return redirect("/");
        if (floor(User::find(Auth::id())->xp / 80000) < $song["requiredLevel"]) return redirect("/songs");
        if ($song->state != "APPROVED" && $song->creator_id != Auth::id()) return redirect("/songs");
        return view('game', ["trackData" => $song->gameData, "ytVideoId" => $song->ytVideoId, "songId" => $songId, "song" => $song, "lbHash" => $this->createToken($songId, Auth::id(), time() + 600)]);
    }

    public function postLeaderboardEntry(Request $request)
    {
        if (!Auth::check()) {
            return new Response(status: 401);
        }
        $data = $request->validate([
            "score" => "integer|required",
            "token" => "string|required",
        ]);
        $tkn = $this->checkToken($data["token"]);
        if ($tkn == null) {
            return new Response(status: 403);
        }
        $song_id = $tkn[0];
        $user_id = $tkn[1];

        if ($user_id != Auth::id()) {
            return new Response(status: 403);
        }

        $entry = LeaderboardEntry::create([
            "user_id" => Auth::id(),
            "song_id" => $song_id,
            "score" => $data["score"],
        ]);
        User::find(Auth::id())->increment("xp", $data["score"]);
        return new Response($entry->id, status: 200);
    }

    public function createToken(int $songId, int $userId, int $expiryDate)
    {
        $tkn = $songId . "-" . $userId . "-" . $expiryDate;
        $hash = hash_hmac("sha256", $tkn, env("APP_KEY"));
        return $tkn . ";" . $hash;
    }

    public function checkToken(string $token)
    {
        $parts = explode(";", $token);
        $tkn = $parts[0];
        $hash = $parts[1];
        if ($hash != hash_hmac("sha256", $tkn, env("APP_KEY"))) {
            return null;
        }
        if (explode("-", $tkn)[2] < time()) {
            return null;
        }
        return explode("-", $tkn);
    }

}
