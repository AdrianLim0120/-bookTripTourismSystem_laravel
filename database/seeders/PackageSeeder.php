<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Add tour Package for each destination
        Package::create([
            'package_name' => 'Kuala Lumpur City Tour',
            'description' => 'Explore the iconic landmarks of Kuala Lumpur including the Petronas Towers, Batu Caves, and Merdeka Square.',
            'price' => 150.00,
            'date' => '2025-05-01',
            'is_active' => true,
            'photo_path' => 'https://www.pelago.com/img/products/MY-Malaysia/kuala-lumpur-city-tour-with-saloma-bridge/7ce6ebed-1efc-4808-93a5-bf860a476f5f_kuala-lumpur-city-tour-with-saloma-bridge-xlarge.jpg',
        ]);

        Package::create([
            'package_name' => 'Johor Theme Park Adventure',
            'description' => 'Enjoy a fun-filled day at the theme parks of Johor, including Legoland and Hello Kitty Town.',
            'price' => 200.00,
            'date' => '2025-06-15',
            'is_active' => true,
            'photo_path' => 'https://st3.depositphotos.com/1252160/15076/i/450/depositphotos_150767534-stock-photo-legoland-malaysia-resort.jpg',
        ]);

        Package::create([
            'package_name' => 'Sabah Wildlife and Nature Tour',
            'description' => 'Experience the natural beauty and wildlife of Sabah, including Mount Kinabalu and wildlife safaris.',
            'price' => 350.00,
            'date' => '2025-07-10',
            'is_active' => true,
            'photo_path' => 'https://www.borneoecotours.com/images/cache/tours/gallery/kinabalu-park-landscape/mt-kinabalu-summit-6-2-600x400.webp',
        ]);

        Package::create([
            'package_name' => 'Sarawak Cultural Discovery',
            'description' => 'Immerse yourself in the rich culture of Sarawak, including visits to indigenous villages and natural reserves.',
            'price' => 250.00,
            'date' => '2025-08-20',
            'is_active' => true,
            'photo_path' => 'https://ik.imagekit.io/tvlk/xpe-asset/AyJ40ZAo1DOyPyKLZ9c3RGQHTP2oT4ZXW+QmPVVkFQiXFSv42UaHGzSmaSzQ8DO5QIbWPZuF+VkYVRk6gh-Vg4ECbfuQRQ4pHjWJ5Rmbtkk=/4153057642776/Sarawak-Cultural-Village-Half-Day-Tour-from-Kuching-84c43e6f-3910-4f71-965f-74f9f6ae8ee4.jpeg?_src=imagekit&tr=c-at_max,h-250,q-100,w-412',
        ]);

        Package::create([
            'package_name' => 'Penang Food and Heritage Tour',
            'description' => 'Explore the cultural and culinary delights of Penang, including street food, heritage sites, and beautiful beaches.',
            'price' => 180.00,
            'date' => '2025-09-05',
            'is_active' => true,
            'photo_path' => 'https://media.tacdn.com/media/attractions-splice-spp-674x446/06/d7/cb/5b.jpg',
        ]);
    }
}
