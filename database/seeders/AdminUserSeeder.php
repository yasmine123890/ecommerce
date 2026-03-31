<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@looma.com',
            'password' => Hash::make('password123'), // غيّرها
            'role' => 'admin',
        ]);
    }
}