<?php

namespace App\Http\Requests;

use App\Enums\SpaceStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpaceStoreRequest extends FormRequest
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
            "name"=>['required','string','max:255'],
            "description"=>['required','string'],
            "type"=>['required','string'],
            "center_id"=>['required','integer','exists:centers,id'],
            "maximum_capacity"=>['required','integer'],
            "hourly_price"=>['required','numeric'],
            "status"=>['required',Rule::enum(SpaceStatus::class)],
        ];
    }
}
