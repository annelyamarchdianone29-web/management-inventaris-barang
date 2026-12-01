<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\AssetInRoom;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Carbon;

class AssetInRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actors = User::pluck('id')->all();
        $rooms  = Room::orderBy('room_code')->pluck('room_code')->all();

        $pick = fn(array $list) => $list[mt_rand(0, count($list) - 1)];

        $log = fn($room, $asset, $status, $at) => AssetInRoom::create([
            'room_code'  => $room,
            'asset_code' => $asset,
            'user'    => fake()->name(),
            'status'     => $status,
            'moved_at'   => $at,
        ]);

        foreach (Asset::orderBy('asset_code')->get() as $asset) {
            $code = $asset->asset_code;

            $at      = Carbon::parse('2026-11-13 08:00')->addMinutes(mt_rand(0, 60 * 24 * 10));
            $current = $pick($rooms);

            $log($current, $code, 'in', $at);

            for ($m = mt_rand(0, 2); $m > 0; $m--) {
                $at = $at->copy()->addHours(mt_rand(2, 72));
                $to = $pick(array_values(array_diff($rooms, [$current])));

                $log($current, $code, 'out', $at);
                $log($to, $code, 'in', $at->copy()->addMinutes(mt_rand(5, 60)));

                $current = $to;
            }
        }
    }
}
