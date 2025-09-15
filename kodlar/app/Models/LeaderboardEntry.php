<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int $song_id
 * @property int $score
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereSongId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaderboardEntry whereUserId($value)
 * @mixin \Eloquent
 */
class LeaderboardEntry extends Model
{
    protected $fillable = [
        "user_id",
        "song_id",
        "score"
    ];
}
