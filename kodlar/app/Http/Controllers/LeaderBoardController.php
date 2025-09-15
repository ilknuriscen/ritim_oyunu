<?php

namespace App\Http\Controllers;

use App\Models\LeaderboardEntry;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderBoardController extends Controller
{

    public function user()
    {
        $users=LeaderboardEntry::where("user_id","1")->get();
        return view("leaderboard",["users"=>$users]);
    }
    public function index(Request $request, int $id)
    {
        $entries = LeaderboardEntry::select(["id", "song_id", "user_id"])->addSelect(DB::raw("MAX(score) as score"))->groupBy("user_id")->where("song_id", $id)->orderByDesc(DB::raw("MAX(score)"))->get();
        return view("leaderBoard", ["entries" => $entries, "song" => Song::find($id)]);
    }

    public function api(Request $request, int $id)
    {
        $entries = LeaderboardEntry::select(["id", "song_id", "user_id"])->addSelect(DB::raw("MAX(score) as score"))->groupBy("user_id")->where("song_id", $id)->orderByDesc(DB::raw("MAX(score)"))->get();
        $resp = [];
        for ($i = 0; $i < sizeof($entries); $i++) {
            $entry = $entries[$i];
            $u = User::find($entry->user_id);
            $resp[] = [
                "rank" => $i + 1,
                "username" => $u->name,
                "starCount" => 0,
                "score" => $entry->score,
            ];
        }
        return response()->json($resp);
    }
}
