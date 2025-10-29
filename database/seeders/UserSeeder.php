<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'role' => 'admin'
        ]);

        // Regular User
        User::create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => 'password',
            'role' => 'user'
        ]);
    }
}
