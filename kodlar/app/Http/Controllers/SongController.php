<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpParser\Error;
use Random\RandomException;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::where("state", "APPROVED")->orderByDesc("created_at")->get();
        $privateSongs = Auth::check() ? Song::where("state", "PENDING")->where("creator_id", Auth::id())->orderByDesc("created_at")->get() : [];
        return view('song', [
            "songs" => [...$songs, ...$privateSongs],
        ]);
    }

    public function api($id)
    {
        $s = Song::find($id);
        if (!$s) return response()->json(null, 404);

        return response()->json([
            "levelRequirement" => $s->requiredLevel,
            "title" => $s->name,
            "artist" => $s->artistName,
            "album" => $s->albumArt,
            "playable" => floor(User::find(Auth::id())->xp / 80000) >= $s->requiredLevel,
        ]);
    }

    public function upload(Request $request)
    {
        return view("upload");
    }

    /**
     * @throws RandomException
     */
    public function uploadOsu(Request $request)
    {
        if (!Auth::check()) return response(status: 401);
        $validated = $request->validate([
            "title" => "required|max:128",
            "artist" => "required|max:128",
            "cover" => "required|image",
            "osuFile" => "required",
            "youtubeUrl" => "required|url",
            "requiredLevel" => "required|integer|min:0|max:10"
        ]);

        $coverPath = "covers/" . strtr(base64_encode(random_bytes(15)), '+/', '-_') . "." . $request->file("cover")->extension();
        $request->file("cover")->storeAs($coverPath);

        $fp = @fopen($request->file("osuFile")->path(), "r");
        $notes = [];
        $bpm = -1;
        $maxLane = 4;

        if ($fp) {
            while (($buffer = fgets($fp, 4096)) !== false) {
                if (str_contains("$buffer", "[TimingPoints]")) {
                    $buffer = fgets($fp, 4096);
                    $parts = explode(",", $buffer);
                    $bpm = 1000 / floatval($parts[1]) * 60;
                }
                if (str_contains("$buffer", "[HitObjects]"))
                    break;
            }
            $i = 0;
            while (($buffer = fgets($fp, 4096)) !== false) {
                $parts = explode(",", $buffer);

                $lane = floor(intval($parts[0]) / 128);
                $time = intval($parts[2]);
                $type = $parts[3] == "1" ? "normal" : "long";
                $length = $parts[3] == "1" ? 0 : intval($parts[5]) - $time;
                $i++;
                if ($lane > $maxLane)
                    $maxLane = $lane;
                $notes[] = [
                    "id" => $i,
                    "lane" => $lane,
                    "length" => $length,
                    "state" => "ready",
                    "time" => $time,
                    "type" => $type
                ];
            }

            if (!feof($fp)) {
                echo "Error: unexpected fgets() fail\n";
            }

            fclose($fp);
        }

        $songData = [
            "albumArt" => "/" . $coverPath,
            "artist" => $validated["artist"],
            "bpm" => $bpm,
            "maxLanes" => $maxLane,
            "name" => $validated["title"],
            "notes" => $notes
        ];

        Song::create([
            "name" => $validated["title"],
            "artistName" => $validated["artist"],
            "albumArt" => "/" . $coverPath,
            "ytVideoId" => $this->getYtId($validated["youtubeUrl"]),
            "lengthSeconds" => 0,// get length from songData
            "gameData" => json_encode($songData),
            "requiredLevel" => $validated["requiredLevel"],
            "creator_id" => Auth::id(),
            "state" => "PENDING",
            "difficulty" => 0
        ]);

        return redirect("/songs");
    }

    public function getCover(Request $request, $id)
    {
        if (!Storage::disk('local')->exists("covers/" . $id))
            return response(status: 404);

        return Storage::disk('local')->download("covers/" . $id);
    }

    private function getYtId(mixed $youtubeUrl)
    {
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $youtubeUrl, $match)) {
            return $match[1];
        }

        throw new Error("Geçersiz YouTube URLi");
    }
}
