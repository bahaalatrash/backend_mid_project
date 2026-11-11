<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
#[Fillable([
    'space_id',
    'customer_id',
    'booking_date',
    'start_time',
    'end_time',
    'status',
    'people_number',
    'total_price'
])]
class Booking extends Model
{
    use HasFactory;
    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
