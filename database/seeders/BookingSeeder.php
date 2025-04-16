<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('bookings')->insert([
            [
                'user_id' => 2,
                'package_id' => 1,
                'quantity' => 2,
                'total_amount' => 2 * 150.00,
                'created_date' => '2025-04-10',
                'updated_date' => '2025-04-12',
            ],
            [
                'user_id' => 2,
                'package_id' => 3,
                'quantity' => 1,
                'total_amount' => 1 * 350.00,
                'created_date' => '2025-04-11',
                'updated_date' => null,
            ],
            [
                'user_id' => 3,
                'package_id' => 2,
                'quantity' => 3,
                'total_amount' => 3 * 200.00,
                'created_date' => '2025-04-13',
                'updated_date' => '2025-04-14',
            ],
            [
                'user_id' => 3,
                'package_id' => 5,
                'quantity' => 2,
                'total_amount' => 2 * 180.00,
                'created_date' => '2025-04-14',
                'updated_date' => null,
            ],
        ]);
    }
}
