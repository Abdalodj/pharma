<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Madame Gerante',
                'email' => 'gerante@pharma.com',
                'password' => bcrypt('password123'),
                'role' => 'gerante',
                'actif' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Assistant 1',
                'email' => 'assistant1@pharma.com',
                'password' => bcrypt('password123'),
                'role' => 'assistant',
                'actif' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Assistant 2',
                'email' => 'assistant2@pharma.com',
                'password' => bcrypt('password123'),
                'role' => 'assistant',
                'actif' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
