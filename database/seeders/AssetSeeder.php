<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\AssetType;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $n = 0;

    foreach (AssetType::orderBy('type_code')->get() as $type) {
        for ($i = 0; $i < $type->quantity; $i++) {
            $n++;

            Asset::create([
                'asset_code' => sprintf('A%03d', $n),
                'type_code'  => $type->type_code,
                'condition'  => mt_rand(1, 100) <= 85 ? 'good' : 'broken',   // 85% good
            ]);
        }
    }
}
}
