<?php

namespace App\Rules;

use App\Models\Booking;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class BookingUpdateStatus implements ValidationRule
{


    public function __construct(protected Booking $booking) {}


    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === 'confirmed') {
            if ($this->booking->status === 'cancelled' || $this->booking->status ===  'rejected') {
                $fail('you cant confirmed a canelled or rejected booking');
            }
        }




        if ($value === 'cancelled') {
            if ($this->booking->status === 'rejected') {
                $fail('you cant cancelled a rejected booking');
            }
        }
    }
}
