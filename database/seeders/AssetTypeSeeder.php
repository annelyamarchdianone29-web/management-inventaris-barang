<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AssetType;
use Illuminate\Support\Carbon;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = [
            'Chair'        => [['Informa', 'Ikea', 'Olympic'],     250000,  900000],
            'Table'        => [['Olympic', 'Ikea', 'Informa'],     600000, 2000000],
            'Monitor'      => [['Dell', 'LG', 'Samsung'],         1500000, 4000000],
            'Keyboard'     => [['Logitech', 'Rexus', 'Razer'],     150000,  600000],
            'Mouse'        => [['Logitech', 'Rexus', 'Razer'],      80000,  400000],
            'Laptop'       => [['Lenovo', 'Asus', 'HP'],          7000000, 15000000],
            'Proyektor'    => [['Epson', 'BenQ', 'Optoma'],       4000000,  9000000],
            'Whiteboard'   => [['Sakura', 'Joyko'],                400000,  900000],
            'AC'           => [['Daikin', 'Panasonic', 'LG'],     3500000,  6000000],
            'Printer'      => [['Canon', 'Epson', 'HP'],          1500000,  3500000],
            'Lemari Arsip' => [['Informa', 'Brother', 'Olympic'], 1200000,  2500000],
            'Dispenser'    => [['Sanken', 'Miyako', 'Cosmos'],     300000,   900000],
        ];

        $i = 0;
        foreach ($catalog as $name => [$brands, $min, $max]) {
            AssetType::create([
                'type_code'        => sprintf('T%03d', $i + 1),
                'name'             => $name,
                'brand'            => $brands[mt_rand(0, count($brands) - 1)],
                'quantity'         => mt_rand(3, 10),
                'price'            => mt_rand($min / 1000, $max / 1000) * 1000,
                'transaction_date' => Carbon::parse('2026-11-01')->addDays($i),
            ]);
            $i++;
        }
    }
}
