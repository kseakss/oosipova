<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function process(Booking $booking)
    {
        // Просто помечаем как оплаченный и редиректим на success
        $booking->update(['status' => 'paid']);
        
        if ($booking->type === 'rental' && $booking->skate_id) {
            $booking->skate?->decrement('quantity');
        }
        
        return redirect()->route('success');
    }

    public function success()
    {
        return view('success');
    }
}