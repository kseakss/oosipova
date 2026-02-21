<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skate extends Model
{
    use HasFactory;

    protected $fillable = ['model', 'brand', 'sizes', 'quantity', 'image', 'is_active'];

    protected $casts = [
        'sizes' => 'array',
        'is_active' => 'boolean'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}