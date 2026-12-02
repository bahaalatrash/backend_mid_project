<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['birth_date', 'user_id', 'gender'])]
class Customer extends Model
{
    use HasFactory;
    public function bookings()
    {
        return $this->belongsToMany(Booking::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function spaces()
    {
        return $this->belongsToMany(Space::class,'bookings')
        ->withPivot(['booking_date']);
    }
}
