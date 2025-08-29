<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class Users extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'Jhelina Caballero',
            'email' => 'jhelinajmcaballero@gmail.com',
            'password' => '123456789',
            'user_level' => 'Customer',
            'phone_number' => '09171234568',
        ]);
        User::create([
            'name' => 'Angel Kathlene Barlis',
            'email' => 'angelkathleneb@gmail.com',
            'password' => '123456789',
            'user_level' => 'Customer',
            'phone_number' => '09171234569',
        ]);
    }
}
