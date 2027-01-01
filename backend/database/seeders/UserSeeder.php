<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Library Owner',
            'phone' => '0900000000',
            'password' => Hash::make('12345678'),
            'role' => 'owner',
        ]);
    }
}
