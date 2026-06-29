<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'reference',
        'transaction_id',
        'phone_number',
        'amount',
        'operator',
        'status',
        'response_code',
        'response_description',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}