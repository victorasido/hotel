<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        // Show reservations that are confirmed, checked_in, or checked_out for invoicing.
        $invoices = Reservation::with(['user', 'room'])
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('invoices.index', compact('invoices'));
    }
}
