<?php

namespace App\Rules;

use App\Models\Space;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class MaxCapacity implements ValidationRule
{


public function __construct(protected $space_id)
{
}

    /**
     *
     *
     *
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
          if(empty($value)){
        return ;

      }

      $space = Space::find($this->space_id);
      $max = $space->maximum_capacity;

      if ($max  < $value) {
            $fail("The  people are more than the maximum capacity .");
        }
    }
}
