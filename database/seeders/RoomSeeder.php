<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jumlah = 10;

        $names = [
            'Ruang IT',
            'Ruang Meeting',
            'Gudang',
            'Ruang HRD',
            'Ruang Keuangan',
            'Ruang Direktur',
            'Ruang Rapat Besar',
            'Lab Komputer',
            'Perpustakaan',
            'Ruang Server',
            'Ruang Admin',
            'Ruang Tunggu',
            'Pantry',
            'Ruang Arsip',
        ];
        
        $floors = ['Lantai 1', 'Lantai 2', 'Lantai 3'];

        $names = collect($names)->shuffle(mt_rand())->take($jumlah)->values();

        foreach ($names as $i => $name) {
            Room::create([
                'room_code' => sprintf('R%03d', $i + 1),
                'room_name' => $name,
                'location'  => $floors[mt_rand(0, count($floors) - 1)],
            ]);
        }
    }
}
