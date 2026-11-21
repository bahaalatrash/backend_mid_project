<?php

namespace App\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Throwable;

class NotPastDate implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        if (empty($value)) {
            return;
        }
    
        try {
            $bookingDate = Carbon::parse($value)->startOfDay();
        } catch (Throwable) {
            $fail("The {$attribute} must be a valid date.");
            return;
        }

        if ($bookingDate->lt(Carbon::today())) {
            $fail("The {$attribute} cannot be in the past.");
        }
    }
}
