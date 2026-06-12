<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Core booking record linking a user (guest) to a room over a date range.
     *
     * check_in_date / check_out_date   → business dates (dates only, no time)
     * checked_in_at / checked_out_at   → actual timestamps recorded by the receptionist
     * total_price                       → pre-computed on booking creation, stored for invoicing
     * status                            → state machine: pending → confirmed → checked_in → checked_out
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();                                                        // BIGINT UNSIGNED PK

            $table->foreignId('user_id')                                         // FK → users.id (guest)
                  ->constrained()
                  ->cascadeOnDelete();                                            // If guest deleted, remove their reservations

            $table->foreignId('room_id')                                         // FK → rooms.id
                  ->constrained()
                  ->restrictOnDelete();                                           // Cannot delete a room with reservations

            $table->date('check_in_date');                                       // Requested check-in date
            $table->date('check_out_date');                                      // Requested check-out date

            $table->enum('status', [
                'pending',
                'confirmed',
                'checked_in',
                'checked_out',
                'cancelled',
            ])->default('pending');

            $table->decimal('total_price', 10, 2);                              // Computed: nights × price_per_night

            $table->timestamp('checked_in_at')->nullable();                      // Actual check-in datetime
            $table->timestamp('checked_out_at')->nullable();                     // Actual check-out datetime

            $table->text('notes')->nullable();                                   // Receptionist notes

            $table->timestamps();

            // Composite index for availability queries (avoidance of full table scans)
            $table->index(['room_id', 'check_in_date', 'check_out_date'], 'idx_room_dates');
            $table->index(['status'], 'idx_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
