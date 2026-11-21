<?php

namespace App\Rules;

use App\Models\Space;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class InActiveCenter implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {


      if(empty($value)){
        return ;

      }

      $center = Space::find($value)->center;

      if ($center->status === "inactive") {
            $fail("The  center is In active  .");
        }

    }
}
