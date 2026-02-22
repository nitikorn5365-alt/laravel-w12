<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rooms')->insert([
            [
                'room_no' => '101',
                'room_type' => 'Standard',
                'price' => 800.00,
                'capacity' => 2,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_no' => '202',
                'room_type' => 'Deluxe',
                'price' => 1500.00,
                'capacity' => 3,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_no' => '303',
                'room_type' => 'Suite',
                'price' => 2500.00,
                'capacity' => 4,
                'status' => 'maintenance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}