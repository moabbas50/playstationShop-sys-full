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
        Schema::create('play_stations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model');
            $table->decimal('hourly_rate', 8, 2); // The hourly rate for renting the device
            $table->boolean('available')->default(true);
            $table->string('device_ip')->nullable();
            $table->string('mac_address')->nullable();
            $table->boolean('online')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('play_stations');
    }
};
