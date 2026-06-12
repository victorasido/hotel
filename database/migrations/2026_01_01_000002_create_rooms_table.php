<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the 'rooms' table representing individual hotel rooms.
     * Status is an enum to enforce valid domain values at the DB level.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();                                                // BIGINT UNSIGNED PK
            $table->string('room_number')->unique();                     // e.g. '101', '202A'
            $table->enum('type', ['single', 'double', 'suite', 'deluxe']);
            $table->decimal('price_per_night', 10, 2);                  // e.g. 99.99
            $table->enum('status', ['available', 'occupied', 'maintenance'])
                  ->default('available');
            $table->text('description')->nullable();                     // Amenities, notes, etc.
            $table->unsignedTinyInteger('floor')->nullable();            // Floor number
            $table->unsignedSmallInteger('capacity')->default(1);        // Max occupants
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
