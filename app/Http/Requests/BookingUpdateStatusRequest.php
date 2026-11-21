<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Rules\BookingUpdateStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\Console\Input\Input;

class BookingUpdateStatusRequest extends FormRequest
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
            "status"=>['string',
            Rule::enum(BookingStatus::class),
            new BookingUpdateStatus($this->route('booking'))]
        ];
    }
}
