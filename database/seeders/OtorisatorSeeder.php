<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OtorisatorSeeder extends Seeder
{
    public function run(): void
    {
        // 1. KaUr Keuangan dan SDM FIT
        User::updateOrCreate(
            ['email' => 'kaursdm@fit.com'],
            [
                'name' => 'KaUr Keuangan dan SDM FIT',
                'password' => Hash::make('kaursdmfit'),
                'role' => 'otorisator',
                'position' => 'kaur',
            ]
        );

        // 2. Wakil Dekan II
        User::updateOrCreate(
            ['email' => 'wadek2@fit.com'],
            [
                'name' => 'Wakil Dekan II',
                'password' => Hash::make('wakildekan2'),
                'role' => 'otorisator',
                'position' => 'wadek2',
            ]
        );
    }
}
