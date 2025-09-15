<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property int $id
 * @property string $name
 * @property string $artistName
 * @property string $albumArt
 * @property string $ytVideoId
 * @property int $lengthSeconds
 * @property int $difficulty
 * @property int $creator_id
 * @property string $state
 * @property string $gameData
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereAlbumArt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereArtistName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereDifficulty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereGameData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereLengthSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Song whereYtVideoId($value)
 * @mixin \Eloquent
 */
class Song extends Model
{
    use HasFactory;
    protected $table = 'songs';
    protected $fillable = [
        'name',
        'artistName',
        'albumArt',
        'ytVideoId',
        'lengthSeconds',
        'difficulty',
        'creator_id',
        "gameData",
        'state',];
}
