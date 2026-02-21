<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';
    
    protected $fillable = [
        'full_name', 
        'phone', 
        'hours', 
        'skate_id', 
        'skate_size', 
        'total_amount', 
        'payment_id', 
        'status', 
        'type'
    ];

    protected $casts = [
        'hours' => 'integer',
        'total_amount' => 'integer'
    ];

    public function skate()
    {
        return $this->belongsTo(Skate::class);
    }
}