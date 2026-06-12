<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class ReservationService
{
    /**
     * Check for available rooms within a given date range.
     * Optionally filter by room type.
     *
     * @param string $checkInDate  (Y-m-d)
     * @param string $checkOutDate (Y-m-d)
     * @param string|null $roomType
     * @return Collection
     */
    public function checkAvailability(string $checkInDate, string $checkOutDate, ?string $roomType = null): Collection
    {
        $query = Room::query();

        if ($roomType) {
            $query->ofType($roomType);
        }

        // Find rooms that DO NOT have any overlapping reservations
        $query->whereDoesntHave('reservations', function ($q) use ($checkInDate, $checkOutDate) {
            // Only consider reservations that are active or could block the room
            $q->whereIn('status', ['pending', 'confirmed', 'checked_in'])
              ->where(function ($subQ) use ($checkInDate, $checkOutDate) {
                  // Overlap condition: (Existing_CheckIn < Requested_CheckOut) AND (Existing_CheckOut > Requested_CheckIn)
                  $subQ->where('check_in_date', '<', $checkOutDate)
                       ->where('check_out_date', '>', $checkInDate);
              });
        });

        return $query->get();
    }

    /**
     * Create a new reservation.
     *
     * @param User $guest
     * @param Room $room
     * @param string $checkInDate
     * @param string $checkOutDate
     * @param string|null $notes
     * @return Reservation
     * @throws Exception
     */
    public function createReservation(User $guest, Room $room, string $checkInDate, string $checkOutDate, ?string $notes = null): Reservation
    {
        // Re-verify availability to prevent double-booking
        $availableRooms = $this->checkAvailability($checkInDate, $checkOutDate);
        if (!$availableRooms->contains('id', $room->id)) {
            throw new Exception("Room {$room->room_number} is no longer available for the selected dates.");
        }

        $checkIn = Carbon::parse($checkInDate);
        $checkOut = Carbon::parse($checkOutDate);
        $nights = $checkIn->diffInDays($checkOut);
        
        if ($nights <= 0) {
            throw new Exception("Check-out date must be after check-in date.");
        }

        $totalPrice = $nights * $room->price_per_night;

        return DB::transaction(function () use ($guest, $room, $checkInDate, $checkOutDate, $totalPrice, $notes) {
            return Reservation::create([
                'user_id'        => $guest->id,
                'room_id'        => $room->id,
                'check_in_date'  => $checkInDate,
                'check_out_date' => $checkOutDate,
                'status'         => 'confirmed', // Assuming auto-confirm for this implementation
                'total_price'    => $totalPrice,
                'notes'          => $notes,
            ]);
        });
    }

    /**
     * Process check-in for a reservation.
     * Updates reservation status and room status.
     *
     * @param Reservation $reservation
     * @return Reservation
     * @throws Exception
     */
    public function processCheckIn(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            if (!$reservation->canCheckIn()) {
                throw new Exception("Reservation #{$reservation->id} cannot be checked in right now. Please verify status and date.");
            }

            // Update reservation
            $reservation->update([
                'status'        => 'checked_in',
                'checked_in_at' => now(),
            ]);

            // Update room
            $reservation->room->update([
                'status' => 'occupied',
            ]);

            return $reservation;
        });
    }

    /**
     * Process check-out for a reservation.
     * Updates reservation status and frees up the room.
     *
     * @param Reservation $reservation
     * @return Reservation
     * @throws Exception
     */
    public function processCheckOut(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            if (!$reservation->canCheckOut()) {
                throw new Exception("Reservation #{$reservation->id} is not currently checked in.");
            }

            // Update reservation
            $reservation->update([
                'status'         => 'checked_out',
                'checked_out_at' => now(),
            ]);

            // Update room
            $reservation->room->update([
                'status' => 'available',
            ]);

            return $reservation;
        });
    }
}
