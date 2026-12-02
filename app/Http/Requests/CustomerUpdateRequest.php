<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Models\Customer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerUpdateRequest extends FormRequest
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
        // $userId = $this->route('id')?->user_id;
        $customer = $this->route('customer');
        $userId = $customer?->user_id;

        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'phone_number' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            "birth_date" => ['nullable', 'date'],
            "gender" => [
                'nullable',
                Rule::enum(Gender::class)
            ],
        ];
    }
}
