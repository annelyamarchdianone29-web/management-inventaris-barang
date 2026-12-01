<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;


class Asset extends Model
{
    /** @use HasFactory<\Database\Factories\AssetFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'm_assets';

    protected $fillable = [
        'asset_code',
        'type_code',
        'condition',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(AssetType::class, 'type_code', 'type_code')->withTrashed();
    }

    public function assetRoom(): HasMany
    {
        return $this->hasMany(AssetInRoom::class);
    }
}
