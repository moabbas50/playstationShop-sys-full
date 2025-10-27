<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // User who made the booking
            $table->foreignId('play_station_id')->constrained()->onDelete('cascade');  // PlayStation being booked
            $table->time('start_time');     // Booking start time
            $table->time('end_time')->nullable();       // Booking end time
            $table->decimal('total_time', 8, 2)->nullable(); // Total time in hours
            $table->decimal('amount', 8, 2)->nullable();
            $table->enum('status', ['in_progress', 'completed', 'canceled'])
                ->default('in_progress');
            $table->date('created_at')->nullable();
            $table->date('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
