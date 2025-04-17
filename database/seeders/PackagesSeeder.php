<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Packages;

class PackagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Add tour packages for each destination
        Packages::create([
            'package_name' => 'Kuala Lumpur City Tour',
            'description' => 'Explore the iconic landmarks of Kuala Lumpur including the Petronas Towers, Batu Caves, and Merdeka Square.',
            'price' => 150.00,
            'date' => '2025-05-01',
            'is_active' => true,
            'photo_path' => 'images/kl_pic.jpg',
        ]);

        Packages::create([
            'package_name' => 'Johor Theme Park Adventure',
            'description' => 'Enjoy a fun-filled day at the theme parks of Johor, including Legoland and Hello Kitty Town.',
            'price' => 200.00,
            'date' => '2025-06-15',
            'is_active' => true,
            'photo_path' => 'images/johor_pic.jpg',
        ]);

        Packages::create([
            'package_name' => 'Sabah Wildlife and Nature Tour',
            'description' => 'Experience the natural beauty and wildlife of Sabah, including Mount Kinabalu and wildlife safaris.',
            'price' => 350.00,
            'date' => '2025-07-10',
            'is_active' => true,
            'photo_path' => 'images/sabah_pic.webp',
        ]);

        Packages::create([
            'package_name' => 'Sarawak Cultural Discovery',
            'description' => 'Immerse yourself in the rich culture of Sarawak, including visits to indigenous villages and natural reserves.',
            'price' => 250.00,
            'date' => '2025-08-20',
            'is_active' => true,
            'photo_path' => 'images/sarawak_pic.webp',
        ]);

        Packages::create([
            'package_name' => 'Penang Food and Heritage Tour',
            'description' => 'Explore the cultural and culinary delights of Penang, including street food, heritage sites, and beautiful beaches.',
            'price' => 180.00,
            'date' => '2025-09-05',
            'is_active' => true,
            'photo_path' => 'images/penang_pic.jpg',
        ]);
    }
}
