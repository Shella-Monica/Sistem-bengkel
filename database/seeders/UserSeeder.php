<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::create([
        //     'name' => 'Erik Setiawan',
        //     'username' => 'Root',
        //     'password' => Hash::make(md5('pekanbaru2024')),
        //     'image' => 'img/user-default.png',
        //     'role' => 'Root',
        // ]);
        // User::create([
        //     'name' => 'Admin Sistem',
        //     'username' => 'admin',
        //     'password' => Hash::make(md5('pekanbaru2024')),
        //     'image' => 'img/user-default.png',
        //     'role' => '24',
        // ]);
        // User::create([
        //     'name' => 'owner Sistem',
        //     'username' => 'owner',
        //     'password' => Hash::make(md5('pekanbaru2024')),
        //     'image' => 'img/user-default.png',
        //     'role' => '26',
        // ]);
        User::create([
            'name' => 'Admin1',
            'username' => 'admin1',
            'password' => Hash::make(md5('gjm2024')),
            'image' => 'img/user-default.png',
            'role' => '26',
        ]);
        User::create([
            'name' => 'Admin2',
            'username' => 'admin2',
            'password' => Hash::make(md5('gjm2024')),
            'image' => 'img/user-default.png',
            'role' => '26',
        ]);
        User::create([
            'name' => 'Admin3',
            'username' => 'admin3',
            'password' => Hash::make(md5('gjm2024')),
            'image' => 'img/user-default.png',
            'role' => '26',
        ]);
    }
}
