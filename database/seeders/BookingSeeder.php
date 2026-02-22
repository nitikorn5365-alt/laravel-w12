<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;

class BookingSeeder extends Seeder
{
    public function run(): void
    {

        $customers = Customer::orderBy('id')->get();
        $rooms = Room::orderBy('id')->get();

        // กันกรณียังไม่ได้ seed customers/rooms
        if ($customers->count() === 0 || $rooms->count() === 0) {
            return;
        }

        Booking::insert([
            [
                'booking_no' => 'BK'.now()->format('Ymd').'-0001',
                'customer_id' => $customers[0]->id,
                'room_id' => $rooms[0]->id,
                'check_in' => now()->addDays(1)->toDateString(),
                'check_out' => now()->addDays(3)->toDateString(),
                'nights' => 2,
                'guests' => 2,
                'booking_status' => 'reserved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'booking_no' => 'BK'.now()->format('Ymd').'-0002',
                'customer_id' => $customers[1]->id,
                'room_id' => $rooms[1]->id,
                'check_in' => now()->addDays(5)->toDateString(),
                'check_out' => now()->addDays(6)->toDateString(),
                'nights' => 1,
                'guests' => 3,
                'booking_status' => 'reserved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'booking_no' => 'BK'.now()->format('Ymd').'-0003',
                'customer_id' => $customers[2]->id,
                'room_id' => $rooms[0]->id,
                'check_in' => now()->subDays(3)->toDateString(),
                'check_out' => now()->subDays(1)->toDateString(),
                'nights' => 2,
                'guests' => 1,
                'booking_status' => 'checked_out',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}