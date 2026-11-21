<?php

namespace App\Http\Requests;

use App\Enums\CenterStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CenterStoreRequest extends FormRequest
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
            'name'=>['required','string','max:255'],
            'description'=>['required','string'],
            'address'=>['required','string'],
            'city'=>['required','string'],
            'country'=>['required','string'],
             'latitude'=>['required','string'],
            'longitude'=>['required','string'],
             'contact_number'=>['required','string'],
            'status'=>['required',Rule::enum(CenterStatus::class)]
        ];
    }
}
