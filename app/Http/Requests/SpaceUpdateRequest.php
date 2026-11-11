<?php

namespace App\Http\Requests;

use App\Enums\SpaceStatus;
use App\Models\Space;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpaceUpdateRequest extends FormRequest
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
             "name"=>['nullable','string','max:255'],
            "description"=>['nullable','string'],
            "type"=>['nullable','string'],
            "center_id"=>['nullable','integer','exists:centers,id'],
            "maximum_capacity"=>['nullable','integer'],
            "hourly_price"=>['nullable','numeric'],
            "status"=>['nullable',Rule::enum(SpaceStatus::class)],
        ];
    }
}
    