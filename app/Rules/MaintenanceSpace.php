<?php

namespace App\Rules;

use App\Models\Space;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class MaintenanceSpace implements ValidationRule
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

      $space = Space::find($value);

      if ($space->status === "maintenance") {
            $fail("The  space  is In Maintenance  .");
        }


    }
}
