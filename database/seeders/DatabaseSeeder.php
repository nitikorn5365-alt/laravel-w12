<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('payments')->delete();
        DB::table('bookings')->delete();
        DB::table('rooms')->delete();
        DB::table('customers')->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
            CustomerSeeder::class,
            RoomSeeder::class,
            BookingSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}