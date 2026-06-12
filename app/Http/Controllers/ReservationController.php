<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Models\Role;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    protected ReservationService $reservationService;

    /**
     * Injecting the ReservationService.
     */
    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Display a listing of reservations and KPI dashboard.
     */
    public function index()
    {
        // For Dashboard Table: Get today's active reservations (or all for demo)
        $reservations = Reservation::with(['user', 'room'])
            ->orderByRaw("FIELD(status, 'checked_in', 'confirmed', 'pending', 'checked_out', 'cancelled')")
            ->orderBy('check_in_date', 'asc')
            ->get();
        
        $today = now()->toDateString();
        
        $kpi = [
            'arrivals' => Reservation::where('check_in_date', $today)->whereIn('status', ['confirmed', 'pending'])->count(),
            'departures' => Reservation::where('check_out_date', $today)->where('status', 'checked_in')->count(),
            'in_house' => Reservation::checkedIn()->count(),
            'available_rooms' => Room::available()->count(),
        ];

        return view('reservations.index', compact('reservations', 'kpi'));
    }

    /**
     * Show the form for searching available rooms and creating a new reservation.
     */
    public function create(Request $request)
    {
        $availableRooms = collect();
        $checkInDate = $request->input('check_in_date');
        $checkOutDate = $request->input('check_out_date');

        if ($checkInDate && $checkOutDate) {
            $availableRooms = $this->reservationService->checkAvailability($checkInDate, $checkOutDate);
        }

        return view('reservations.create', compact('availableRooms', 'checkInDate', 'checkOutDate'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'check_in_date'  => 'required|date|before:check_out_date',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        // Auto-create a dummy guest user for demo purposes if none exist
        $guest = User::first();
        if (!$guest) {
            $role = Role::firstOrCreate(['name' => 'guest'], ['description' => 'Guest User']);
            $guest = User::create([
                'role_id'  => $role->id,
                'name'     => 'Demo Guest',
                'email'    => 'guest@example.com',
                'password' => bcrypt('password')
            ]);
        }

        $room = Room::findOrFail($request->input('room_id'));

        try {
            $this->reservationService->createReservation(
                $guest,
                $room,
                $request->input('check_in_date'),
                $request->input('check_out_date'),
                $request->input('notes')
            );

            return redirect()->route('reservations.index')->with('success', 'Reservation booked successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Process check-in.
     */
    public function checkIn(Reservation $reservation)
    {
        try {
            $this->reservationService->processCheckIn($reservation);
            return back()->with('success', "Reservation #{$reservation->id} checked in successfully.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Process check-out.
     */
    public function checkOut(Reservation $reservation)
    {
        try {
            $this->reservationService->processCheckOut($reservation);
            return back()->with('success', "Reservation #{$reservation->id} checked out successfully.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display a simple invoice for printing.
     */
    public function invoice(Reservation $reservation)
    {
        return view('reservations.invoice', compact('reservation'));
    }
}
