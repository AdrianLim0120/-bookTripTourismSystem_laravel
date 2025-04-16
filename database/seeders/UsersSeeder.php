<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; 

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'email' => 'admin@example.com',
            'password' => bcrypt('abc123'),
            'name' => 'Admin',
            'contact_number' => '0123456789',
            'is_admin' => true,
        ]);

        User::create([
            'email' => 'user1@example.com',
            'password' => bcrypt('password123'),
            'name' => 'User1',
            'contact_number' => '0125556789',
            'is_admin' => false,
        ]);

        User::create([
            'email' => 'user2@example.com',
            'password' => bcrypt('password123'),
            'name' => 'User2',
            'contact_number' => '0125556789',
            'is_admin' => false,
        ]);
    }
}
