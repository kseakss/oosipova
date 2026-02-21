<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    const TICKET_PRICE = 300;
    const RENTAL_PRICE_PER_HOUR = 150;

    public function bookTicket(Request $request)
    {
        // Отладка: смотрим что пришло
        Log::info('bookTicket called', $request->all());
        
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $booking = Booking::create([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'type' => 'ticket',
                'total_amount' => self::TICKET_PRICE,
                'status' => 'pending',
                'hours' => null
            ]);

            Log::info('Ticket booking created', ['id' => $booking->id]);
            
            // ВАЖНО: редирект на payment.process
            return redirect()->route('payment.process', ['booking' => $booking->id]);
            
        } catch (\Exception $e) {
            Log::error('Error creating ticket: ' . $e->getMessage());
            return back()->with('error', 'Ошибка при создании бронирования');
        }
    }

    public function bookRental(Request $request)
    {
        Log::info('bookRental called', $request->all());
        
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'hours' => 'required|in:1,2,3,4',
            'skate_size' => 'nullable|string|max:10'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $totalAmount = self::RENTAL_PRICE_PER_HOUR * $request->hours;

            $booking = Booking::create([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'hours' => $request->hours,
                'skate_size' => $request->skate_size,
                'type' => 'rental',
                'total_amount' => $totalAmount,
                'status' => 'pending'
            ]);

            Log::info('Rental booking created', ['id' => $booking->id]);
            
            // ВАЖНО: редирект на payment.process
            return redirect()->route('payment.process', ['booking' => $booking->id]);
            
        } catch (\Exception $e) {
            Log::error('Error creating rental: ' . $e->getMessage());
            return back()->with('error', 'Ошибка при создании бронирования');
        }
    }
}