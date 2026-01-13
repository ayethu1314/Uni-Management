<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user ကို update or create
        User::updateOrCreate(
            ['email' => 'ayethu1314@gmail.com'], // unique check
            [
                
                'role' => 'admin',
                'password' => Hash::make('11111111'), // default password
                'phone' => '09250696010',
                
            ]
        );
    }
}
