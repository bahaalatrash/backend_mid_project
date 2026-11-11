<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingUpdateRequest extends FormRequest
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
            "customer_id" => ['nullable', 'integer', 'exists:customers,id'],
            "space_id" => ['nullable', 'integer', 'exists:spaces,id'],
            "booking_date" => ['nullable', 'date'],
            "start_time" => ['nullable', 'timezone'],
            "end_time" => ['nullable', 'timezone'],
            "people_number" => ['nullable', 'integer', 'min:1'],
            "total_price" => ['nullable', 'numeric'],
            "status" => ['nullable', Rule::enum(BookingStatus::class)]

        ];
    }
}
