<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plate'    => 'required|string|max:10',
            'model'    => 'required|string|max:100',
            'capacity' => 'required|string|max:50',
            'type'     => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'plate.required'    => 'A placa é obrigatória.',
            'model.required'    => 'O modelo é obrigatório.',
            'capacity.required' => 'A capacidade é obrigatória.',
            'type.required'     => 'O tipo é obrigatório.',
        ];
    }
}
