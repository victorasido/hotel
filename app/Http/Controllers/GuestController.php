<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GuestController extends Controller
{
    public function index()
    {
        // Get guests (non-admin users)
        $guests = User::whereHas('role', function($q) {
            $q->where('name', '!=', 'admin');
        })->with('role')->withCount('reservations')->orderBy('created_at', 'desc')->get();
        
        // Calculate KPI for the React Dashboard summary cards
        $kpi = [
            'total' => User::count(),
            'admins' => User::whereHas('role', function($q) { $q->whereIn('name', ['admin', 'superadmin']); })->count(),
            'receptionists' => User::whereHas('role', function($q) { $q->where('name', 'resepsionis'); })->count(),
        ];
        
        return Inertia::render('Guests/Index', [
            'guests' => $guests,
            'kpi' => $kpi
        ]);
    }
}
