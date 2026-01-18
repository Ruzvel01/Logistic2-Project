<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profiledriver;
use Illuminate\Support\Facades\Hash;

class ProfiledriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = [
            [
                'name' => 'Juan Dela Cruz',
                'username' => 'juan123',
                'email' => 'juan@example.com',
                'password' => Hash::make('password'),
                'phone' => '09171234567',
                'profile_picture' => null,
            ],
            [
                'name' => 'Maria Santos',
                'username' => 'maria_s',
                'email' => 'maria@example.com',
                'password' => Hash::make('password'),
                'phone' => '09181234567',
                'profile_picture' => null,
            ],
            [
                'name' => 'Pedro Reyes',
                'username' => 'pedro_r',
                'email' => 'pedro@example.com',
                'password' => Hash::make('password'),
                'phone' => '09201234567',
                'profile_picture' => null,
            ],
            [
                'name' => 'Ana Lopez',
                'username' => 'ana_l',
                'email' => 'ana@example.com',
                'password' => Hash::make('password'),
                'phone' => '09301234567',
                'profile_picture' => null,
            ],
        ];

        foreach ($drivers as $driver) {
            Profiledriver::create($driver);
        }
    }
}
