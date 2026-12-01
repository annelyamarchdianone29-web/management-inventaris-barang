<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetType extends Model
{
    /** @use HasFactory<\Database\Factories\AssetTypeFactory> */
    use HasFactory, SoftDeletes;
    protected $table = 'm_asset_types';

    protected $fillable = [
        'type_code',
        'name',
        'brand',
        'quantity',
        'price',
        'transaction_date',
    ];

    public function asset(): HasMany
    {
        return $this->hasMany(Asset::class, 'type_code', 'type_code');
    }
}
