<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetInRoom extends Model
{
    /** @use HasFactory<\Database\Factories\AssetInRoomFactory> */
    use HasFactory;

    protected $table = 't_asset_in_rooms';

    protected $fillable = [
        'room_code',
        'asset_code',
        'user',
        'status',
        'moved_at'
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_code', 'room_code')->withTrashed();
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_code', 'asset_code')->withTrashed();
    }

    
}

