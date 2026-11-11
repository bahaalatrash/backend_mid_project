<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "customer_id"=>['required','integer','exists:customers,id'],
            "space_id" => ['required','integer','exists:spaces,id'],
            "booking_date"=>['required','date'],
            "start_time"=>['required','timezone'],
             "end_time"=>['required','timezone'],
             "people_number"=>['required','integer','min:1'],
             "total_price"=>['required','numeric'],
             

        ];
    }
}
