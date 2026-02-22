<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('customers')->insert([
            [
                'name' => 'สมชาย ใจดี',
                'phone' => '0812345678',
                'email' => 'somchai@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'สุดา สุขใจ',
                'phone' => '0899999999',
                'email' => 'suda@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ธนา เก่งมาก',
                'phone' => '0861112222',
                'email' => 'thana@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}