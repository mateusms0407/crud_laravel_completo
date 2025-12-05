<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DriverRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Permite que qualquer usuário autorizado faça a requisição
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'CNH'  => 'required|string|max:20|unique:drivers,CNH,' . $this->driver?->id,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do motorista é obrigatório.',
            'name.string'   => 'O nome deve ser um texto.',
            'name.max'      => 'O nome não pode ultrapassar 150 caracteres.',

            'CNH.required' => 'A CNH é obrigatória.',
            'CNH.string'   => 'A CNH deve ser um texto.',
            'CNH.max'      => 'A CNH não pode ultrapassar 20 caracteres.',
            'CNH.unique'   => 'Esta CNH já está cadastrada.',
        ];
    }
}
