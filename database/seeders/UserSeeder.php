<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jumlah = 8;

        $first = ['Budi', 'Siti', 'Agus', 'Dewi', 'Rizky', 'Putri', 'Andi', 'Rina', 'Joko', 'Maya', 'Eko', 'Nur'];
        $last  = ['Santoso', 'Rahayu', 'Pratama', 'Lestari', 'Hidayat', 'Wulandari', 'Saputra', 'Kusuma', 'Wijaya', 'Permata'];

        // satu akun tetap supaya gampang login saat development
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => 'password',
        ]);

        for ($i = 1; $i <= $jumlah; $i++) {
            $f = $first[mt_rand(0, count($first) - 1)];
            $l = $last[mt_rand(0, count($last) - 1)];

            User::create([
                'name'     => "$f $l",
                'email'    => strtolower("$f.$l$i") . '@example.com',   // budi.santoso1@example.com
                'password' => 'password',
            ]);
        }
    }
}
