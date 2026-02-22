<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Booking;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
    

        $bookings = Booking::orderBy('id')->get();

        if ($bookings->count() === 0) {
            return;
        }

        Payment::insert([
            [
                'booking_id' => $bookings[0]->id,
                'method' => 'transfer',
                'amount' => 1600.00,
                'payment_status' => 'paid',
                'paid_at' => now()->toDateTimeString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'booking_id' => $bookings[2]->id,
                'method' => 'cash',
                'amount' => 1600.00,
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(2)->toDateTimeString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}