<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['name', 'description', 'type', 'center_id', 'maximum_capacity', 'hourly_price', 'status'])]
class Space extends Model
{
    use HasFactory;
    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function bookings()
    {
        return $this->hasOne(Booking::class);
    }
    // public function Customer()
    // {
    //     return $this->belongsToMany(Customer::class);
    // }
}
