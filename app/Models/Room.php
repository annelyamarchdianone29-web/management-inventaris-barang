<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'm_rooms';

    protected $fillable = [
        'room_code',
        'room_name',
        'location',
        
    ];

    public function assetRoom(): HasMany
    {
        return $this->hasMany(AssetInRoom::class);
    }
}
