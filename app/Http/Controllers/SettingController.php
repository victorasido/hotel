<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Static configuration for demo purposes
        $settings = [
            'hotel_name' => 'Hotel PMS',
            'email' => 'contact@hotelpms.com',
            'phone' => '+1 (555) 123-4567',
            'address' => '123 Luxury Ave, City, Country',
            'currency' => 'USD ($)',
            'tax_rate' => '10%',
        ];

        return view('settings.index', compact('settings'));
    }
}
