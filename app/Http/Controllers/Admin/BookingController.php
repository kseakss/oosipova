<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('skate')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function tickets()
    {
        $tickets = Booking::where('type', 'ticket')->latest()->get();
        return view('admin.bookings.tickets', compact('tickets'));
    }

    public function rentals()
    {
        $rentals = Booking::where('type', 'rental')->with('skate')->latest()->get();
        return view('admin.bookings.rentals', compact('rentals'));
    }
}