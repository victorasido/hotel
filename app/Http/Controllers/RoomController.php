<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount('reservations')->orderBy('room_number')->get();
        return view('rooms.index', compact('rooms'));
    }
}
