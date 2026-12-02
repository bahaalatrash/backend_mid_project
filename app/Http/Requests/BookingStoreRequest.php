<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Rules\InActiveCenter;
use App\Rules\MaintenanceSpace;
use App\Rules\MaxCapacity;
use App\Rules\NotPastDate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            // "customer_id" => ['required', 'integer', 'exists:customers,id'],
            "space_id" => [
                'required',
                'integer',
                'exists:spaces,id',
                new MaintenanceSpace(),
                new InActiveCenter(),
            ],

            "booking_date" => [
                'required',
                'date',
                new NotPastDate(),
            ],
            "start_time" => ['required', 'date_format:H:i'],
            "end_time" => ['required', 'date_format:H:i', 'after:start_time'],
            "people_number" => [
                'required',
                'integer',
                'min:1',
                new MaxCapacity($this->input('space_id'))
            ],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            if ($this->hasBookingOverlap()) {
                $validator->errors()->add(
                    'start_time',
                    'This space is already booked during the selected time.'
                );
            }
        });
    }




    protected function hasBookingOverlap(): bool
    {

        $spaceId = $this->input('space_id');
        $bookingDate = $this->input('booking_date');
        $startTime = $this->input('start_time');
        $endTime = $this->input('end_time');

        return Booking::where('space_id', $spaceId)
            ->where('booking_date', $bookingDate)
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }
}
