<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_no', 30)->unique();

            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();

            $table->date('check_in');
            $table->date('check_out');

            $table->unsignedSmallInteger('nights');
            $table->unsignedSmallInteger('guests')->default(1);

            $table->enum('booking_status', ['reserved', 'checked_in', 'cancelled', 'checked_out'])
                  ->default('reserved');

            $table->timestamps();

            $table->index(['check_in', 'check_out']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};