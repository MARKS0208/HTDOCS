<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin One',
            'email' => 'adminone@gmail.com',
            'password' => '123456789',
            'user_level' => 'Administrator',
            'branch' => 'Stall LGC 03 168 Shopping Mall Soler',
            'phone_number' => '09171234567',
        ]);

        User::create([
            'name' => 'Admin Two',
            'email' => 'admintwo@gmail.com',
            'password' => '123456789',
            'user_level' => 'Administrator',
            'branch' => 'St Binondo Manila',
            'phone_number' => '09181234567',
        ]);

        User::create([
            'name' => 'Admin Three',
            'email' => 'adminthree@gmail.com',
            'password' => '123456789',
            'user_level' => 'Administrator',
            'branch' => 'Stall C9 Disensyo Pandi Wedding Depot',
            'phone_number' => '09192223333',
        ]);

        User::create([
            'name' => 'Admin Four',
            'email' => 'adminfour@gmail.com',
            'password' => '123456789',
            'user_level' => 'Administrator',
            'branch' => 'Grace Park St Bagong Barrio Pandi Bulacan',
            'phone_number' => '09229998888',
        ]);
    }
}
