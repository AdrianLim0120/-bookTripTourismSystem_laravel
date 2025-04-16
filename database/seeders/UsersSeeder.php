<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Users; 

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Users::create([
            'email' => 'admin@example.com',
            'password' => bcrypt('abc123'),
            'name' => 'Admin',
            'contact_number' => '0123456789',
            'is_admin' => true,
        ]);

        Users::create([
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'name' => 'User',
            'contact_number' => '0125556789',
            'is_admin' => false,
        ]);
    }
}
