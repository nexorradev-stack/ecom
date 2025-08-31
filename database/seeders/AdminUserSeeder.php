<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Change these if you want different defaults
        $email = 'admin@guleythreads.com';
        $password = 'password123'; // change in production

        User::updateOrCreate(
            ['email' => $email],
            [
                 
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );
    }
}
